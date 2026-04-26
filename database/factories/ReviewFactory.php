<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'external_id' => fake()->optional()->uuid(),
            'platform' => fake()->randomElement(['google', 'trustpilot', 'manual']),
            'reviewer_name' => fake()->optional()->name(),
            'review_text' => fake()->paragraph(2),
            'rating' => fake()->optional()->numberBetween(1, 5),
            'sentiment' => fake()->randomElement([
                Review::SENTIMENT_POSITIVE,
                Review::SENTIMENT_NEUTRAL,
                Review::SENTIMENT_NEGATIVE,
            ]),
            'confidence_score' => fake()->numberBetween(0, 100),
            'status' => fake()->randomElement([
                Review::STATUS_NEW,
                Review::STATUS_PENDING,
                Review::STATUS_APPROVED,
                Review::STATUS_POSTED,
            ]),
            'ai_reply' => fake()->optional()->sentences(2, true),
            'posted_at' => null,
        ];
    }

    public function newStatus(): self
    {
        return $this->state(fn () => [
            'status' => Review::STATUS_NEW,
            'sentiment' => Review::SENTIMENT_NEUTRAL,
            'confidence_score' => 0,
            'ai_reply' => null,
            'posted_at' => null,
        ]);
    }
}
