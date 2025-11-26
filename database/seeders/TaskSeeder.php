<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        if ($users->count() < 2) {
            $this->command->warn('Недостаточно пользователей для создания задач. Создайте хотя бы 2 пользователя.');
            return;
        }

        $tasks = [
            [
                'title' => 'Разработать API для мобильного приложения',
                'description' => 'Необходимо создать RESTful API с документацией для мобильного приложения',
                'status' => Task::STATUS_IN_PROGRESS,
                'priority' => Task::PRIORITY_HIGH,
                'creator_id' => $users[0]->id,
                'assignee_id' => $users[1]->id,
                'deadline' => now()->addDays(7),
            ],
            [
                'title' => 'Исправить баги в форме регистрации',
                'description' => 'Пользователи жалуются на проблемы с валидацией email',
                'status' => Task::STATUS_NEW,
                'priority' => Task::PRIORITY_MEDIUM,
                'creator_id' => $users[1]->id,
                'assignee_id' => $users[0]->id,
                'deadline' => now()->addDays(3),
            ],
            [
                'title' => 'Обновить документацию проекта',
                'description' => 'Добавить описание новых функций и API endpoints',
                'status' => Task::STATUS_DONE,
                'priority' => Task::PRIORITY_LOW,
                'creator_id' => $users[0]->id,
                'assignee_id' => $users[0]->id,
                'deadline' => null,
            ],
            [
                'title' => 'Оптимизировать запросы к базе данных',
                'description' => 'Слишком долгая загрузка страницы со списком пользователей',
                'status' => Task::STATUS_NEW,
                'priority' => Task::PRIORITY_HIGH,
                'creator_id' => $users[0]->id,
                'assignee_id' => null,
                'deadline' => now()->addDays(1),
            ],
            [
                'title' => 'Настроить CI/CD pipeline',
                'description' => 'Автоматизировать деплой на production сервер',
                'status' => Task::STATUS_IN_PROGRESS,
                'priority' => Task::PRIORITY_MEDIUM,
                'creator_id' => $users[1]->id,
                'assignee_id' => $users[1]->id,
                'deadline' => now()->addDays(14),
            ],
        ];

        // Добавляем дополнительные задачи если пользователей больше 2
        if ($users->count() >= 3) {
            $tasks[] = [
                'title' => 'Провести code review',
                'description' => 'Проверить код последних pull request',
                'status' => Task::STATUS_NEW,
                'priority' => Task::PRIORITY_MEDIUM,
                'creator_id' => $users[2]->id,
                'assignee_id' => $users[0]->id,
                'deadline' => now()->addDays(2),
            ];
        }

        if ($users->count() >= 4) {
            $tasks[] = [
                'title' => 'Написать unit-тесты',
                'description' => 'Покрыть тестами новые контроллеры',
                'status' => Task::STATUS_DONE,
                'priority' => Task::PRIORITY_HIGH,
                'creator_id' => $users[3]->id,
                'assignee_id' => $users[2]->id,
                'deadline' => now()->subDays(2),
            ];
        }

        foreach ($tasks as $taskData) {
            Task::create($taskData);
        }

        $this->command->info('Создано ' . count($tasks) . ' тестовых задач.');
    }
}
