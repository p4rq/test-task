<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    /**
     * Атрибуты, доступные для массового заполнения.
     */
    protected $fillable = [
        'user_id',
        'task_id',
        'message',
    ];

    /**
     * Получить пользователя, который оставил комментарий.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Получить задачу, к которой относится комментарий.
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }
}
