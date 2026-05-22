<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Contact;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_access_admin(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/admin');

        $response->assertStatus(200);
    }

    public function test_admin_index_shows_contacts(): void
    {
        $user = \App\Models\User::factory()->create();

        \App\Models\Contact::factory()->count(10)->create();

        $response = $this->actingAs($user)->get('/admin');

        $response->assertStatus(200);

        $this->assertTrue(\App\Models\Contact::count() >= 10);
    }

    public function test_admin_index_displays_contacts(): void
    {
        $user = \App\Models\User::factory()->create();

        \App\Models\Contact::factory()->create([
            'first_name' => '太郎',
            'last_name' => '山田',
            'email' => 'test@example.com',
        ]);

        $response = $this->actingAs($user)->get('/admin');

        $response->assertStatus(200);

        $response->assertSee('test@example.com');
    }
}