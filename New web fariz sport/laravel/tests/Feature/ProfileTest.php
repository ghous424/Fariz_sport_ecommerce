<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use DatabaseTransactions;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create(['is_active' => true]);

        $response = $this->actingAs($user)->get('/account/profile');

        $response->assertStatus(200);
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create(['is_active' => true]);

        $response = $this->actingAs($user)->from('/account/profile')->put('/account/profile', [
            'name' => 'Test User Updated',
            'email' => 'test@example.com',
            'phone' => '081234567890'
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect('/account/profile');

        $user->refresh();

        $this->assertSame('Test User Updated', $user->name);
    }
}
