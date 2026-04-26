<?php

namespace App\Services;

use App\Models\Review;
use Illuminate\Support\Facades\Log;

class ReplyPosterService
{
    public function postReply(Review $review): void
    {
        Log::info('Reply posted to platform (simulated).', [
            'review_id' => $review->id,
            'company_id' => $review->company_id,
            'platform' => $review->platform,
        ]);

        $review->update([
            'status' => Review::STATUS_POSTED,
            'posted_at' => now(),
        ]);
    }
}
