<?php

namespace App\Http\Controllers;

use App\Models\WebsiteRating;
use App\Models\TrainingSchedule;
use Carbon\Carbon;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // TRAINING STATISTICS
        $completions = $user->trainingCompletions()
            ->with('trainingSchedule')
            ->whereDate('scheduled_date', '<=', today())
            ->get();

        $completedDates = $completions
            ->pluck('scheduled_date')
            ->map(function ($date) {
                return Carbon::parse($date)->startOfDay();
            })
            ->unique()
            ->sort()
            ->values();

        $bestStreak = 0;
        $currentRun = 0;
        $previousDate = null;

        foreach ($completedDates as $date) {
            if (
                $previousDate &&
                $previousDate->copy()->addDay()->isSameDay($date)
            ) {
                $currentRun++;
            } else {
                $currentRun = 1;
            }

            $bestStreak = max($bestStreak, $currentRun);
            $previousDate = $date;
        }

        $currentStreak = 0;

        if ($previousDate && (
            $previousDate->isToday() ||
            $previousDate->isYesterday()
        )) {
            $currentStreak = $currentRun;
        }

        $completedSessions = $completions->count();

        $totalDistance = $completions->sum(function ($completion) {
            return $completion->trainingSchedule->target_distance ?? 0;
        });

        // NEXT TRAINING
        $nextTraining = TrainingSchedule::where('user_id', $user->id)
            ->whereDate('training_date', '>=', today())
            ->whereDoesntHave('completions', function ($query) {
                $query->whereDate('scheduled_date', today());
            })
            ->orderBy('training_date')
            ->orderBy('training_time')
            ->first();

        // EVENT REGISTRATIONS
        $registrations = $user->eventRegistrations()
            ->with('event')
            ->latest()
            ->get();

        $registrationCount = $registrations->count();

        $approvedRegistrations = $registrations
            ->filter(function ($registration) {
                return $registration->registration_status === 'approved'
                    && $registration->event
                    && $registration->event->event_date->isFuture();
            });

        $upcomingEvents = $approvedRegistrations->count();

        $nextEvent = $approvedRegistrations
            ->sortBy(function ($registration) {
                return $registration->event->event_date;
            })
            ->first();

        // WEBSITE RATING
        $averageRating = WebsiteRating::avg('rating') ?? 0;
        $totalRatings = WebsiteRating::count();

        $userRating = $user->websiteRating;

        return view('user.dashboard', compact(
            'user',
            'currentStreak',
            'completedSessions',
            'totalDistance',
            'nextTraining',
            'registrations',
            'registrationCount',
            'upcomingEvents',
            'nextEvent',
            'averageRating',
            'totalRatings',
            'userRating'
        ));
    }
}