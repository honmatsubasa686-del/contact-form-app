<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = Tag::all();

        $faker = fake('ja_JP');

        for ($i = 0; $i < 20; $i++) {

            $category = Category::inRandomOrder()->first();

            $contact = Contact::create([
                'category_id' => $category->id,
                'first_name' => $faker->firstName(),
                'last_name' => $faker->lastName(),
                'gender' => rand(1, 3),
                'email' => $faker->email(),
                'tel' => $faker->numerify('090########'),
                'address' => $faker->address(),
                'building' => $faker->buildingNumber(),
                'detail' => $faker->realText(100),
            ]);

            $contact->tags()->attach(
                $tags->random(rand(1, 3))->pluck('id')->toArray()
            );
        }
    }
}