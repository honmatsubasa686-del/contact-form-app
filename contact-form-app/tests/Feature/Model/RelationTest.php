<?php

namespace Tests\Feature\Model;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;

class RelationTest extends TestCase
{
    use RefreshDatabase;

    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_category_has_many_contacts(): void
    {
        $category = Category::factory()->create();

        Contact::factory()->count(3)->create([
            'category_id' => $category->id,
        ]);

        $this->assertCount(3, $category->contacts);
    }

    public function test_contact_belongs_to_category(): void
    {
        $contact = Contact::factory()->create();

        $this->assertInstanceOf(Category::class, $contact->category);
    }

    public function test_contact_belongs_to_many_tags(): void
    {
        $contact = Contact::factory()->create();

        $tags = Tag::factory()->count(2)->create();

        $contact->tags()->sync($tags->pluck('id'));

        $this->assertCount(2, $contact->tags);
    }
}
