<?php

namespace App\Http\Controllers;

use App\Models\WebsiteRating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function index()
    {
        $ratings = WebsiteRating::with('user')
            ->latest()
            ->get();

        $averageRating = WebsiteRating::avg('rating') ?? 0;
        $totalRatings = WebsiteRating::count();

        $ratingCounts = [];

        for ($i = 1; $i <= 5; $i++) {
            $ratingCounts[$i] = WebsiteRating::where('rating', $i)->count();
        }

        $recentFeedback = WebsiteRating::with('user')
            ->whereNotNull('feedback')
            ->where('feedback', '!=', '')
            ->latest()
            ->take(4)
            ->get();

        $userRating = auth()->user()->websiteRating;

        return view('user.rating', compact(
            'ratings',
            'averageRating',
            'totalRatings',
            'ratingCounts',
            'recentFeedback',
            'userRating'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'feedback' => 'nullable|string|max:500'
        ]);

        WebsiteRating::updateOrCreate(
            ['user_id' => auth()->id()],
            [
                'rating' => $request->rating,
                'feedback' => $request->feedback
            ]
        );

        return redirect()->route('user.rating.submitted');
    }

        public function submitted()
    {
        $userRating = auth()->user()->websiteRating;

        if (!$userRating) {
            return redirect()->route('user.rating');
        }

        $averageRating = WebsiteRating::avg('rating') ?? 0;
        $totalRatings = WebsiteRating::count();

        $ratingCounts = [];

        for ($i = 1; $i <= 5; $i++) {
            $ratingCounts[$i] = WebsiteRating::where('rating', $i)->count();
        }

        $recentFeedback = WebsiteRating::with('user')
            ->whereNotNull('feedback')
            ->where('feedback', '!=', '')
            ->latest()
            ->take(4)
            ->get();

        return view('user.rating-submitted', compact(
            'userRating',
            'averageRating',
            'totalRatings',
            'ratingCounts',
            'recentFeedback'
        ));
    }
}