<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tasks = Task::all();
        $users = User::all();

        if ($tasks->isEmpty() || $users->isEmpty()) {
            $this->command->warn('Недостаточно данных для создания комментариев.');
            return;
        }

        $comments = [
            [
                'task_id' => $tasks[0]->id ?? null,
                'user_id' => $users[1]->id ?? null,
                'message' => 'Отличная задача! Уже приступил к работе.',
            ],
            [
                'task_id' => $tasks[0]->id ?? null,
                'user_id' => $users[0]->id ?? null,
                'message' => 'Спасибо! Жду результатов к концу недели.',
            ],
            [
                'task_id' => $tasks[1]->id ?? null,
                'user_id' => $users[0]->id ?? null,
                'message' => 'Баг критичный, нужно исправить как можно скорее.',
            ],
            [
                'task_id' => $tasks[2]->id ?? null,
                'user_id' => $users[1]->id ?? null,
                'message' => 'Документация обновлена, можно проверять.',
            ],
            [
                'task_id' => $tasks[3]->id ?? null,
                'user_id' => $users[0]->id ?? null,
                'message' => 'Обратите внимание на запросы в цикле.',
            ],
        ];

        foreach ($comments as $commentData) {
            if ($commentData['task_id'] && $commentData['user_id']) {
                Comment::create($commentData);
            }
        }

        $this->command->info('Создано ' . Comment::count() . ' тестовых комментариев.');
    }
}
