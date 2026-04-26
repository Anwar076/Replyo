<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_see_marketing_home_page(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Replyo');
    }

    public function test_authenticated_user_can_also_see_marketing_home_page(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Open dashboard');
    }
}
