<?php

namespace Tests\Feature;

use App\Jobs\ProcessReviewJob;
use App\Models\Company;
use App\Models\Review;
use App\Models\User;
use App\Services\AIService;
use App\Services\ReplyPosterService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewAutomationTest extends TestCase
{
    use RefreshDatabase;

    public function test_process_review_job_auto_posts_safe_reviews(): void
    {
        $user = User::factory()->create();
        $company = Company::factory()->create([
            'user_id' => $user->id,
            'auto_reply_enabled' => true,
        ]);
        $review = Review::factory()->create([
            'company_id' => $company->id,
            'status' => Review::STATUS_NEW,
            'sentiment' => Review::SENTIMENT_NEUTRAL,
            'confidence_score' => 0,
            'ai_reply' => null,
        ]);

        $aiService = new class extends AIService
        {
            public function detectSentiment(string $review): string
            {
                return Review::SENTIMENT_POSITIVE;
            }

            public function getConfidenceScore(string $review): int
            {
                return 90;
            }

            public function generateReply(string $review, string $tone): string
            {
                return 'Bedankt voor je positieve review! We helpen je graag weer.';
            }
        };

        app()->instance(AIService::class, $aiService);

        $job = new ProcessReviewJob($review->id);
        $job->handle(app(AIService::class), app(ReplyPosterService::class));

        $review->refresh();

        $this->assertSame(Review::STATUS_POSTED, $review->status);
        $this->assertSame(Review::SENTIMENT_POSITIVE, $review->sentiment);
        $this->assertSame(90, $review->confidence_score);
        $this->assertNotNull($review->ai_reply);
        $this->assertNotNull($review->posted_at);
    }

    public function test_process_review_job_marks_uncertain_reviews_as_pending(): void
    {
        $user = User::factory()->create();
        $company = Company::factory()->create([
            'user_id' => $user->id,
            'auto_reply_enabled' => true,
        ]);
        $review = Review::factory()->create([
            'company_id' => $company->id,
            'status' => Review::STATUS_NEW,
            'sentiment' => Review::SENTIMENT_NEUTRAL,
            'confidence_score' => 0,
            'ai_reply' => null,
        ]);

        $aiService = new class extends AIService
        {
            public function detectSentiment(string $review): string
            {
                return Review::SENTIMENT_NEGATIVE;
            }

            public function getConfidenceScore(string $review): int
            {
                return 64;
            }

            public function generateReply(string $review, string $tone): string
            {
                return 'Dank voor je feedback. Wat vervelend dat je ervaring niet goed was, we lossen dit graag op.';
            }
        };

        app()->instance(AIService::class, $aiService);

        $job = new ProcessReviewJob($review->id);
        $job->handle(app(AIService::class), app(ReplyPosterService::class));

        $review->refresh();

        $this->assertSame(Review::STATUS_PENDING, $review->status);
        $this->assertSame(Review::SENTIMENT_NEGATIVE, $review->sentiment);
        $this->assertSame(64, $review->confidence_score);
        $this->assertNotNull($review->ai_reply);
        $this->assertNull($review->posted_at);
    }
}
