<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ContactValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_is_required(): void
    {
        $category = Category::factory()->create();

        $response = $this->post('/contacts', [
            'first_name' => '太郎',
            'last_name' => '山田',
            'gender' => 1,

            'email' => 'invalid-email',

            'tel1' => '090',
            'tel2' => '1234',
            'tel3' => '5678',

            'address' => '東京',
            'category_id' => $category->id,
            'detail' => 'テスト問い合わせ',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_tel1_is_required(): void
    {
        $category = Category::factory()->create();

        $response = $this->post('/contacts', [
            'first_name' => '太郎',
            'last_name' => '山田',
            'gender' => 1,

            'email' => 'test@example.com',

            'tel1' => '',
            'tel2' => '1234',
            'tel3' => '5678',

            'address' => '東京',
            'category_id' => $category->id,
            'detail' => 'テスト問い合わせ',
        ]);

        $response->assertSessionHasErrors('tel1');
    }

    public function test_category_is_required(): void
    {
        $response = $this->post('/contacts', [
            'first_name' => '太郎',
            'last_name' => '山田',
            'gender' => 1,

            'email' => 'test@example.com',

            'tel1' => '090',
            'tel2' => '1234',
            'tel3' => '5678',

            'address' => '東京',
            'category_id' => '',

            'detail' => 'テスト問い合わせ',
        ]);

        $response->assertSessionHasErrors('category_id');
    }
}