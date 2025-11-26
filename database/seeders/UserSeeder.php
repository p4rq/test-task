<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Минимальное количество тестовых пользователей.
     */
    private const MIN_TEST_USERS = 5;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Создаем основного тестового пользователя
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        // Создаем дополнительных тестовых пользователей
        $additionalUsers = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Bob Johnson',
                'email' => 'bob@example.com',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Alice Williams',
                'email' => 'alice@example.com',
                'password' => Hash::make('password'),
            ],
        ];

        foreach ($additionalUsers as $userData) {
            User::create($userData);
        }

        // Генерируем случайных пользователей для достижения минимального количества
        $currentUserCount = User::count();
        if ($currentUserCount < self::MIN_TEST_USERS) {
            User::factory(self::MIN_TEST_USERS - $currentUserCount)->create();
        }
    }
}
