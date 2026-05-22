<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //管理者ユーザーを作成
        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
            'name' => 'Test User',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);
    }
}
