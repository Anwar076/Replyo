<?php

namespace App\Services;

use App\Models\Review;
use Illuminate\Support\Facades\Log;
use OpenAI\Laravel\Facades\OpenAI;
use Throwable;

class AIService
{
    public function detectSentiment(string $review): string
    {
        $result = $this->askModel(
            'Return ONLY one word: positive, neutral, or negative.',
            $review
        );

        $sentiment = strtolower(trim($result));

        if (! in_array($sentiment, [Review::SENTIMENT_POSITIVE, Review::SENTIMENT_NEUTRAL, Review::SENTIMENT_NEGATIVE], true)) {
            return Review::SENTIMENT_NEUTRAL;
        }

        return $sentiment;
    }

    public function getConfidenceScore(string $review): int
    {
        $result = $this->askModel(
            'Return ONLY a number between 0 and 100 that represents your confidence score.',
            $review
        );

        if (! is_numeric(trim($result))) {
            return 60;
        }

        return max(0, min(100, (int) round((float) $result)));
    }

    public function generateReply(string $review, string $tone): string
    {
        $prompt = <<<PROMPT
You are a professional customer support agent.

Company tone of voice: {$tone}

Write a short and friendly reply to this review.

Rules:
- Always thank the customer
- If negative: show empathy and offer help
- If positive: be enthusiastic
- Max 4 sentences
- Write in Dutch

Review:
{$review}
PROMPT;

        $result = $this->askModel($prompt, $review);

        return trim($result) !== '' ? trim($result) : 'Bedankt voor je review. We waarderen je feedback enorm.';
    }

    private function askModel(string $systemPrompt, string $userPrompt): string
    {
        try {
            $response = OpenAI::chat()->create([
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $userPrompt],
                ],
                'temperature' => 0.2,
            ]);

            return (string) data_get($response, 'choices.0.message.content', '');
        } catch (Throwable $exception) {
            Log::warning('AI service fallback used', [
                'message' => $exception->getMessage(),
            ]);

            return '';
        }
    }
}
