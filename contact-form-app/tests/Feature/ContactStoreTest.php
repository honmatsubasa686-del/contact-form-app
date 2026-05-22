<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Contact;

class ContactStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_can_be_stored(): void
    {
        $category = \App\Models\Category::factory()->create();

        $tags = \App\Models\Tag::factory()->count(2)->create();

        $response = $this->postJson('/api/v1/contacts', [
            'tag_ids' => $tags->pluck('id')->toArray(),
        ]);

        // リクエスト送信
        $response = $this->postJson('/api/v1/contacts', [
            'first_name' => '太郎',
            'last_name' => '山田',
            'gender' => 1,
            'email' => 'test@example.com',

            'tel1' => '090',
            'tel2' => '1234',
            'tel3' => '5678',

            'address' => '東京',
            'building' => null,
            'category_id' => $category->id,
            'detail' => 'テスト問い合わせ',

            'tag_ids' => $tags->pluck('id')->toArray(),
        ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('contacts', [
            'email' => 'test@example.com',
        ]);
    }
}
