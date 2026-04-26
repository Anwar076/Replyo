<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Review;
use App\Services\AIService;
use App\Services\ReplyPosterService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $reviews = Review::query()
            ->with('company')
            ->whereHas('company', fn ($query) => $query->where('user_id', $request->user()->id))
            ->latest()
            ->paginate(10);

        return view('reviews.index', [
            'reviews' => $reviews,
        ]);
    }

    public function create(Request $request): View
    {
        $companies = $request->user()->companies()
            ->orderBy('name')
            ->get();

        return view('reviews.create', [
            'companies' => $companies,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_id' => ['required', 'integer', 'exists:companies,id'],
            'review_text' => ['required', 'string', 'max:3000'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'platform' => ['nullable', 'string', 'max:50'],
            'reviewer_name' => ['nullable', 'string', 'max:255'],
        ]);

        $company = Company::query()
            ->where('user_id', $request->user()->id)
            ->findOrFail($validated['company_id']);

        $review = $company->reviews()->create([
            'external_id' => null,
            'platform' => $validated['platform'] ?? 'manual',
            'reviewer_name' => $validated['reviewer_name'] ?? null,
            'review_text' => $validated['review_text'],
            'rating' => $validated['rating'] ?? null,
            'sentiment' => Review::SENTIMENT_NEUTRAL,
            'confidence_score' => 0,
            'status' => Review::STATUS_NEW,
            'ai_reply' => null,
            'posted_at' => null,
        ]);

        return redirect()
            ->route('reviews.index')
            ->with('success', 'Review toegevoegd. De scheduler verwerkt deze automatisch.');
    }

    public function edit(Request $request, Review $review): View
    {
        $this->authorize('update', $review);

        return view('reviews.edit', [
            'review' => $review->load('company'),
        ]);
    }

    public function update(Request $request, Review $review): RedirectResponse
    {
        $this->authorize('update', $review);

        $validated = $request->validate([
            'ai_reply' => ['required', 'string', 'max:3000'],
        ]);

        $review->update([
            'ai_reply' => $validated['ai_reply'],
            'status' => in_array($review->status, [Review::STATUS_POSTED], true)
                ? Review::STATUS_POSTED
                : Review::STATUS_PENDING,
        ]);

        return redirect()
            ->route('reviews.index')
            ->with('success', 'AI-antwoord succesvol bijgewerkt.');
    }

    public function generateReply(Request $request, Review $review, AIService $aiService): RedirectResponse
    {
        $this->authorize('update', $review);

        $review->load('company');

        $sentiment = $aiService->detectSentiment($review->review_text);
        $confidence = $aiService->getConfidenceScore($review->review_text);
        $reply = $aiService->generateReply($review->review_text, $review->company->tone_of_voice);

        $review->update([
            'sentiment' => $sentiment,
            'confidence_score' => $confidence,
            'ai_reply' => $reply,
            'status' => Review::STATUS_PENDING,
            'posted_at' => null,
        ]);

        return redirect()
            ->route('reviews.index')
            ->with('success', 'AI-antwoord opnieuw gegenereerd.');
    }

    public function approveAndPost(Request $request, Review $review, ReplyPosterService $replyPosterService): RedirectResponse
    {
        $this->authorize('update', $review);

        if (blank($review->ai_reply)) {
            return redirect()
                ->route('reviews.index')
                ->with('error', 'Genereer eerst een AI-antwoord voordat je kunt posten.');
        }

        $review->update([
            'status' => Review::STATUS_APPROVED,
        ]);

        $replyPosterService->postReply($review);

        return redirect()
            ->route('reviews.index')
            ->with('success', 'Review goedgekeurd en geplaatst.');
    }
}
