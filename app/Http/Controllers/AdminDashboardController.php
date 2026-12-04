<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\User;
use App\Models\WebsiteRating;
use Illuminate\Http\Request;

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
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $pendingCount = EventRegistration::where('registration_status', 'pending')->count();

        return view('admin.payments', compact('registrations', 'pendingCount', 'search'));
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
