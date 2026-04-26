<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewOwnershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_only_sees_their_own_reviews(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $ownerCompany = Company::factory()->for($owner)->create();
        $otherCompany = Company::factory()->for($other)->create();

        Review::factory()->for($ownerCompany)->create([
            'review_text' => 'Mijn review zichtbaar',
        ]);
        Review::factory()->for($otherCompany)->create([
            'review_text' => 'Andermans review',
        ]);

        $response = $this->actingAs($owner)->get(route('reviews.index'));

        $response->assertOk();
        $response->assertSee('Mijn review zichtbaar');
        $response->assertDontSee('Andermans review');
    }

    public function test_user_cannot_modify_review_from_other_company(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $ownerCompany = Company::factory()->for($owner)->create();
        $otherCompany = Company::factory()->for($other)->create();

        Review::factory()->for($ownerCompany)->create();
        $otherReview = Review::factory()->for($otherCompany)->create([
            'status' => Review::STATUS_PENDING,
        ]);

        $response = $this->actingAs($owner)->post(route('reviews.generate-reply', $otherReview));

        $response->assertForbidden();
    }
}
