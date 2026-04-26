<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $query = Review::query()
            ->whereHas('company', fn ($builder) => $builder->where('user_id', $request->user()->id));

        $stats = [
            'total_reviews' => (clone $query)->count(),
            'pending_reviews' => (clone $query)->where('status', Review::STATUS_PENDING)->count(),
            'auto_posted_reviews' => (clone $query)
                ->where('status', Review::STATUS_POSTED)
                ->where('sentiment', Review::SENTIMENT_POSITIVE)
                ->where('confidence_score', '>=', 80)
                ->whereHas('company', fn ($builder) => $builder->where('auto_reply_enabled', true))
                ->count(),
        ];

        $recentReviews = Review::query()
            ->with('company')
            ->whereHas('company', fn ($builder) => $builder->where('user_id', $request->user()->id))
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentReviews'));
    }
}
