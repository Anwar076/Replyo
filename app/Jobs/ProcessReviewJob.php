<?php

namespace App\Jobs;

use App\Models\Review;
use App\Services\AIService;
use App\Services\ReplyPosterService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessReviewJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $reviewId
    ) {
    }

    public function handle(AIService $aiService, ReplyPosterService $replyPosterService): void
    {
        $review = Review::with('company')->find($this->reviewId);

        if (! $review || $review->status !== Review::STATUS_NEW) {
            return;
        }

        $sentiment = $aiService->detectSentiment($review->review_text);
        $confidence = $aiService->getConfidenceScore($review->review_text);
        $aiReply = $aiService->generateReply(
            $review->review_text,
            $review->company->tone_of_voice,
        );

        $review->forceFill([
            'sentiment' => $sentiment,
            'confidence_score' => $confidence,
            'ai_reply' => $aiReply,
        ]);

        $review->save();

        if ($review->qualifiesForAutoPosting()) {
            $replyPosterService->postReply($review);

            return;
        }

        $review->status = Review::STATUS_PENDING;
        $review->save();
    }
}
