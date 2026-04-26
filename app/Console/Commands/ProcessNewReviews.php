<?php

namespace App\Console\Commands;

use App\Jobs\ProcessReviewJob;
use App\Models\Review;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:process-new-reviews')]
#[Description('Dispatch processing jobs for new reviews')]
class ProcessNewReviews extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $reviewIds = Review::query()
            ->where('status', Review::STATUS_NEW)
            ->pluck('id');

        if ($reviewIds->isEmpty()) {
            $this->info('No new reviews found.');

            return self::SUCCESS;
        }

        foreach ($reviewIds as $reviewId) {
            ProcessReviewJob::dispatch($reviewId);
        }

        $this->info(sprintf('Queued %d review(s) for processing.', $reviewIds->count()));

        return self::SUCCESS;
    }
}
