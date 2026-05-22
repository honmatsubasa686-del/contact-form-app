<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);

        $response->assertSee('Contact');
    }

    public function test_thanks_page_can_be_displayed(): void
    {
        $response = $this->get('/thanks');

        $response->assertStatus(200);
    }
    public function test_contact_form_fields_are_displayed(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);

        $response->assertSee('first_name', false);
        $response->assertSee('last_name', false);
        $response->assertSee('email', false);
        $response->assertSee('address', false);
    }

    public function test_confirm_page_can_be_displayed(): void
    {
        $category = \App\Models\Category::factory()->create();

        $response = $this->post('/contacts/confirm', [
            'first_name' => '太郎',
            'last_name' => '山田',
            'gender' => 1,

            'email' => 'test@example.com',

            'tel1' => '090',
            'tel2' => '1234',
            'tel3' => '5678',

            'address' => '東京',
            'building' => '青山ビル',

            'category_id' => $category->id,

            'detail' => 'テスト問い合わせ',
        ]);

        $response->assertStatus(200);

        $response->assertSee('太郎');
        $response->assertSee('山田');
        $response->assertSee('test@example.com');
    }
}
