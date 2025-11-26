<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    /**
     * Допустимые статусы задач.
     */
    public const STATUS_NEW = 'new';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_DONE = 'done';

    /**
     * Допустимые приоритеты задач.
     */
    public const PRIORITY_LOW = 'low';
    public const PRIORITY_MEDIUM = 'medium';
    public const PRIORITY_HIGH = 'high';

    /**
     * Атрибуты, доступные для массового заполнения.
     */
    protected $fillable = [
        'title',
        'description',
        'status',
        'priority',
        'creator_id',
        'assignee_id',
        'deadline',
    ];

    /**
     * Атрибуты, которые должны быть преобразованы.
     */
    protected $casts = [
        'deadline' => 'date',
    ];

    /**
     * Получить создателя задачи.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    /**
     * Получить исполнителя задачи.
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    /**
     * Получить все комментарии к задаче.
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->with('user')->latest();
    }

    /**
     * Получить массив всех статусов.
     */
    public static function getStatuses(): array
    {
        return [
            self::STATUS_NEW => 'Новая',
            self::STATUS_IN_PROGRESS => 'В процессе',
            self::STATUS_DONE => 'Выполнена',
        ];
    }

    /**
     * Получить массив всех приоритетов.
     */
    public static function getPriorities(): array
    {
        return [
            self::PRIORITY_LOW => 'Низкий',
            self::PRIORITY_MEDIUM => 'Средний',
            self::PRIORITY_HIGH => 'Высокий',
        ];
    }

    /**
     * Получить человекочитаемое имя статуса.
     */
    public function getStatusLabelAttribute(): string
    {
        return self::getStatuses()[$this->status] ?? $this->status;
    }

    /**
     * Получить человекочитаемое имя приоритета.
     */
    public function getPriorityLabelAttribute(): string
    {
        return self::getPriorities()[$this->priority] ?? $this->priority;
    }
}
