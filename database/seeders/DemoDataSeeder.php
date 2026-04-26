<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@replyo.app'],
            [
                'name' => 'Replyo Demo',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );

        $company = Company::firstOrCreate(
            [
                'user_id' => $user->id,
                'name' => 'Demo Fietsenwinkel',
            ],
            [
                'tone_of_voice' => 'Vriendelijk, behulpzaam en oplossingsgericht',
                'auto_reply_enabled' => true,
            ]
        );

        if ($company->reviews()->exists()) {
            return;
        }

        $company->reviews()->createMany([
            [
                'external_id' => 'demo-1',
                'platform' => 'google',
                'reviewer_name' => 'Sanne',
                'review_text' => 'Super goede service, mijn fiets was snel gerepareerd!',
                'rating' => 5,
                'sentiment' => Review::SENTIMENT_NEUTRAL,
                'confidence_score' => 0,
                'status' => Review::STATUS_NEW,
            ],
            [
                'external_id' => 'demo-2',
                'platform' => 'trustpilot',
                'reviewer_name' => 'Mark',
                'review_text' => 'Prima winkel, levering duurde iets langer dan verwacht.',
                'rating' => 3,
                'sentiment' => Review::SENTIMENT_NEUTRAL,
                'confidence_score' => 0,
                'status' => Review::STATUS_NEW,
            ],
            [
                'external_id' => 'demo-3',
                'platform' => 'manual',
                'reviewer_name' => 'Anoniem',
                'review_text' => 'Onvriendelijke service aan de balie en geen terugkoppeling ontvangen.',
                'rating' => 2,
                'sentiment' => Review::SENTIMENT_NEUTRAL,
                'confidence_score' => 0,
                'status' => Review::STATUS_NEW,
            ],
        ]);
    }
}
