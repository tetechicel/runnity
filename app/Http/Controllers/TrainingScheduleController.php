<?php

namespace App\Http\Controllers;

use App\Models\TrainingSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TrainingScheduleController extends Controller
{
    // Menampilkan jadwal latihan user
    public function index()
    {
        $user = auth()->user();

        $trainings = $user->trainingSchedules()
            ->with('completions')
            ->orderBy('training_date', 'asc')
            ->get();

        foreach ($trainings as $training) {
            $training->nextTrainingDate = $this->getNextTrainingDate($training);
        }

        $completedTrainings = $user->trainingCompletions()
            ->with('trainingSchedule')
            ->orderBy('completed_at', 'desc')
            ->get();

        $completedSessions = $completedTrainings->count();

                $streaks = $this->calculateStreaks($user);

        $currentStreak = $streaks['currentStreak'];
        $bestStreak = $streaks['bestStreak'];

        $plannedTrainings = $trainings->filter(function ($training) {
            return $training->nextTrainingDate !== null;
        });

        $plannedSessions = $plannedTrainings->count();

        $trainings = $plannedTrainings;

        return view('user.training.index', compact(
            'trainings',
            'completedTrainings',
            'completedSessions',
            'plannedSessions',
            'currentStreak',
            'bestStreak'
        ));
    }

    public function create()
    {
        return view('user.training.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'training_date' => 'required|date',
            'training_time' => 'required',
            'training_type' => 'required|in:Easy Run,Tempo Run,Long Run,Recovery Run,Interval Run',
            'target_distance' => 'nullable|numeric|min:0.5|max:100',
            'notes' => 'nullable|string|max:300',
            'repeat_type' => 'required|in:once,daily,weekly,monthly,custom',
            'repeat_days' => 'required_if:repeat_type,weekly,custom|array|min:1',
            'repeat_days.*' => 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
        ]);

        // WEEKLY HANYA BOLEH MEMILIH SATU HARI
        if (
            $validated['repeat_type'] === 'weekly' &&
            count($validated['repeat_days']) !== 1
        ) {
            return back()
                ->withErrors([
                    'repeat_days' => 'Please select only one day for weekly training.'
                ])
                ->withInput();
        }

        auth()->user()->trainingSchedules()->create([
            'training_date' => $validated['training_date'],
            'training_time' => $validated['training_time'],
            'training_type' => $validated['training_type'],
            'target_distance' => $validated['target_distance'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'repeat_type' => $validated['repeat_type'],
            'repeat_days' => in_array($validated['repeat_type'], ['weekly', 'custom'])
                ? $validated['repeat_days']
                : null,
            'status' => 'planned',
        ]);

        return redirect()
            ->route('user.training')
            ->with('success', 'Training schedule added successfully!');
    }

    private function getNextTrainingDate($training)
    {
        $today = Carbon::today();

        $startDate = Carbon::parse($training->training_date);

        $completedDates = $training->completions
            ->pluck('scheduled_date')
            ->map(function ($date) {
                return Carbon::parse($date)->format('Y-m-d');
            })
            ->toArray();

        // Jadwal sekali saja
        if ($training->repeat_type === 'once') {

            $date = $startDate->format('Y-m-d');

            if (in_array($date, $completedDates)) {
                return null;
            }

            if ($startDate->lt($today)) {
                return null;
            }

            return $startDate;
        }

        // Cari jadwal berikutnya
        $date = $startDate->copy();

        if ($date->lt($today)) {
            $date = $today->copy();
        }

        for ($i = 0; $i < 730; $i++) {

            $isSchedule = false;

            switch ($training->repeat_type) {

                case 'daily':
                    $isSchedule = true;
                    break;

                case 'weekly':
                case 'custom':
                    $days = $training->repeat_days ?? [];

                    $isSchedule = in_array(
                        strtolower($date->format('l')),
                        $days
                    );
                    break;

                case 'monthly':
                    $isSchedule = $date->day === $startDate->day;
                    break;
            }

            $dateString = $date->format('Y-m-d');

            if (
                $isSchedule &&
                !in_array($dateString, $completedDates)
            ) {
                return $date->copy();
            }

            $date->addDay();
        }

        return null;
    }

    private function calculateStreaks($user)
    {
        $today = Carbon::today();

        $completedDates = $user->trainingCompletions()
            ->pluck('scheduled_date')
            ->map(function ($date) {
                return Carbon::parse($date)->startOfDay();
            })
            ->filter(function ($date) use ($today) {
                return $date->lte($today);
            })
            ->map(function ($date) {
                return $date->format('Y-m-d');
            })
            ->unique()
            ->sort()
            ->values();

        $bestStreak = 0;
        $currentRun = 0;
        $previousDate = null;

        foreach ($completedDates as $date) {
            $currentDate = Carbon::parse($date);

            if (
                $previousDate &&
                $previousDate->copy()->addDay()->isSameDay($currentDate)
            ) {
                $currentRun++;
            } else {
                $currentRun = 1;
            }

            $bestStreak = max($bestStreak, $currentRun);

            $previousDate = $currentDate;
        }

        $currentStreak = 0;

        if ($previousDate && (
            $previousDate->isToday() ||
            $previousDate->isYesterday()
        )) {
            $currentStreak = $currentRun;
        }

        return [
            'currentStreak' => $currentStreak,
            'bestStreak' => $bestStreak
        ];
    }

    public function complete(Request $request, $id)
    {
        $request->validate([
            'scheduled_date' => 'required|date'
        ]);

        $training = auth()->user()
            ->trainingSchedules()
            ->with('completions')
            ->findOrFail($id);

        $nextDate = $this->getNextTrainingDate($training);

        // PASTIKAN TANGGAL YANG DIKIRIM ADALAH JADWAL BERIKUTNYA
        if (
            !$nextDate ||
            $nextDate->format('Y-m-d') !== $request->scheduled_date ||
            !$nextDate->isToday()
        ) {
            return back()->with('error', 'Training can only be completed on its scheduled date.');
        }

        // CEGAH PENYELESAIAN GANDA
        $alreadyCompleted = $training->completions()
            ->whereDate('scheduled_date', $request->scheduled_date)
            ->exists();

        if ($alreadyCompleted) {
            return back()->with('error', 'This training has already been completed.');
        }

        $training->completions()->create([
            'scheduled_date' => $request->scheduled_date,
            'completed_at' => now()
        ]);

        return redirect()
            ->route('user.training')
            ->with('success', 'Training completed successfully!');
    }

        public function destroy($id)
    {
        $training = auth()->user()
            ->trainingSchedules()
            ->findOrFail($id);

        $training->delete();

        return redirect()
            ->route('user.training')
            ->with('success', 'Training schedule deleted successfully!');
    }
}