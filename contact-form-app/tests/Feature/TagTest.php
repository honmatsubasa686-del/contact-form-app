<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Tag;
use Tests\TestCase;
use App\Models\User;

class TagTest extends TestCase
{
    use RefreshDatabase;

    public function test_tag_can_be_created(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/admin/tags', [
            'name' => 'テストタグ',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('tags', [
            'name' => 'テストタグ',
        ]);
    }

    public function test_tag_can_be_updated(): void
    {
        $user = User::factory()->create();

        $tag = Tag::factory()->create([
            'name' => '古いタグ',
        ]);

        $response = $this->actingAs($user)->put("/admin/tags/{$tag->id}", [
            'name' => '新しいタグ',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('tags', [
            'name' => '新しいタグ',
        ]);
    }

    public function test_tag_can_be_deleted(): void
    {
        $user = User::factory()->create();

        $tag = Tag::factory()->create();

        $response = $this->actingAs($user)->delete("/admin/tags/{$tag->id}");

        $response->assertRedirect();

        $this->assertDatabaseMissing('tags', [
            'id' => $tag->id,
        ]);
    }
}
