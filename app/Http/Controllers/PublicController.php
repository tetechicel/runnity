<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\Event;
use App\Models\WebsiteRating;

class PublicController extends Controller
{
public function landing()
{
    // EVENT
    $upcomingEvents = Event::where('event_date', '>=', now())
        ->orderBy('event_date')
        ->get();

    $nextEvent = $upcomingEvents->first();

    $totalEvents = Event::where('event_date', '>=', now())->count();


    // COMMUNITY
    $featuredCommunities = Community::with('city')
        ->orderByDesc('members')
        ->take(3)
        ->get();

    $totalCommunities = Community::count();
    $totalMembers = Community::sum('members');

    $totalCities = Community::distinct('city_id')
        ->count('city_id');

    $communityCities = Community::with('city')
        ->get()
        ->pluck('city.name')
        ->filter()
        ->unique()
        ->values();


    // WEBSITE RATING
    $averageRating = WebsiteRating::avg('rating') ?? 0;
    $totalRatings = WebsiteRating::count();

    $ratingDistribution = [];

    for ($i = 5; $i >= 1; $i--) {
        $ratingDistribution[$i] = WebsiteRating::where('rating', $i)->count();
    }

    $testimonials = WebsiteRating::with('user')
        ->whereNotNull('feedback')
        ->where('feedback', '!=', '')
        ->latest()
        ->take(3)
        ->get();


    return view('public.landing', compact(
        'upcomingEvents',
        'nextEvent',
        'totalEvents',
        'featuredCommunities',
        'totalCommunities',
        'totalCities',
        'communityCities',
        'averageRating',
        'totalRatings',
        'ratingDistribution',
        'testimonials',
        'totalMembers',
    ));
}
}