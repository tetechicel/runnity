<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\User;
use App\Models\WebsiteRating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function registrations(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $registrations = EventRegistration::with(['user', 'event'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('full_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhereHas('event', fn ($eventQuery) => $eventQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderBy('created_at')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $pendingCount = EventRegistration::where('registration_status', 'pending')->count();
        $approvablePendingCount = EventRegistration::query()
            ->where('registration_status', 'pending')
            ->whereNotNull('payment_proof')
            ->where('payment_proof', '<>', '')
            ->count();

        return view('admin.payments', compact('registrations', 'pendingCount', 'approvablePendingCount', 'search'));
    }

    public function approvePendingRegistrations()
    {
        $approvedCount = DB::transaction(function () {
            $registrations = EventRegistration::query()
                ->where('registration_status', 'pending')
                ->whereNotNull('payment_proof')
                ->where('payment_proof', '<>', '')
                ->lockForUpdate()
                ->get();

            foreach ($registrations as $registration) {
                $registration->update([
                    'registration_status' => 'approved',
                    'reviewed_by' => auth()->id(),
                    'reviewed_at' => now(),
                    'rejection_note' => null,
                ]);
            }

            return $registrations->count();
        });

        return back()->with('success', "{$approvedCount} pending payment(s) approved successfully.");
    }

    public function approveRegistration(EventRegistration $registration)
    {
        if ($registration->registration_status !== 'pending') {
            return back()->with('error', 'This registration has already been reviewed.');
        }

        $registration->update([
            'registration_status' => 'approved',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'rejection_note' => null,
        ]);

        return back()->with('success', 'Registration approved successfully.');
    }

    public function rejectRegistration(Request $request, EventRegistration $registration)
    {
        if ($registration->registration_status !== 'pending') {
            return back()->with('error', 'This registration has already been reviewed.');
        }

        $validated = $request->validate([
            'rejection_note' => 'required|string|max:1000',
        ]);

        $registration->update([
            'registration_status' => 'rejected',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'rejection_note' => $validated['rejection_note'],
        ]);

        return back()->with('success', 'Registration rejected successfully.');
    }

    public function index()
    {
        $totalCommunities = Community::count();
        $totalEvents = Event::count();
        $totalUsers = User::where('role', 'user')->count();
        $registrationsToReview = EventRegistration::where('registration_status', 'pending')->count();

        $upcomingEvents = Event::where('event_date', '>=', now())
            ->orderBy('event_date')
            ->limit(5)
            ->get();

        $recentRegistrations = EventRegistration::with(['user', 'event'])
            ->latest()
            ->limit(5)
            ->get();

        $ratingSummary = WebsiteRating::query()
            ->selectRaw('COUNT(*) as total, AVG(rating) as average')
            ->first();

        return view('admin.dashboard', [
            'totalCommunities' => $totalCommunities,
            'totalEvents' => $totalEvents,
            'totalUsers' => $totalUsers,
            'registrationsToReview' => $registrationsToReview,
            'upcomingEvents' => $upcomingEvents,
            'recentRegistrations' => $recentRegistrations,
            'ratingCount' => (int) $ratingSummary->total,
            'ratingAverage' => $ratingSummary->average,
        ]);
    }
}
