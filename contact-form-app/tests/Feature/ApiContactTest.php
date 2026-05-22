<?php

namespace Tests\Feature;

use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Category;

class ApiContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_contacts_index(): void
    {
        Contact::factory()->count(3)->create();

        $response = $this->getJson('/api/v1/contacts');

        $response->assertStatus(200);
    }

    public function test_contact_show(): void
    {
        $contact = Contact::factory()->create();

        $response = $this->getJson("/api/v1/contacts/{$contact->id}");

        $response->assertStatus(200);
    }

    public function test_contact_store(): void
    {
        $category = \App\Models\Category::factory()->create();
        $tags = \App\Models\Tag::factory()->count(2)->create();

        $response = $this->postJson('/api/v1/contacts', [
            'first_name' => '太郎',
            'last_name' => '山田',
            'gender' => 1,
            'email' => 'test@example.com',
            'category_id' => $category->id,

            'tel1' => '090',
            'tel2' => '1234',
            'tel3' => '5678',

            'address' => '東京都',
            'category_id' => $category->id,
            'detail' => 'テスト',

            'tags' => $tags->pluck('id')->toArray(),
        ]);
        $response->assertStatus(201);
    }

    public function test_contact_update(): void
    {
        $category = \App\Models\Category::factory()->create();

        $contact = Contact::factory()->create();

        $response = $this->putJson("/api/v1/contacts/{$contact->id}", [
            'first_name' => '更新',
            'last_name' => '太郎',
            'gender' => 1,
            'email' => 'update@example.com',

            'tel1' => '090',
            'tel2' => '9999',
            'tel3' => '9999',

            'address' => '大阪',
            'category_id' => $category->id,
            'detail' => '更新テスト',
        ]);

        $response->assertStatus(200);
    }

    public function test_contact_delete(): void
    {
        $contact = Contact::factory()->create();

        $response = $this->deleteJson("/api/v1/contacts/{$contact->id}");

        $response->assertStatus(200);
    }
}