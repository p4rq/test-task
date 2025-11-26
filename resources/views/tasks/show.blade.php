@extends('layouts.app')

@section('title', $task->title)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="bi bi-file-text me-2"></i>{{ $task->title }}
                </h4>
                <div class="btn-group">
                    @can('update', $task)
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-light">
                            <i class="bi bi-pencil me-1"></i>Редактировать
                        </a>
                    @endcan
                    @can('delete', $task)
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline" onsubmit="return confirm('Вы уверены, что хотите удалить эту задачу?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="bi bi-trash me-1"></i>Удалить
                            </button>
                        </form>
                    @endcan
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong class="text-muted">Статус:</strong><br>
                        @if($task->status === \App\Models\Task::STATUS_NEW)
                            <span class="badge bg-secondary fs-6">{{ $task->status_label }}</span>
                        @elseif($task->status === \App\Models\Task::STATUS_IN_PROGRESS)
                            <span class="badge bg-primary fs-6">{{ $task->status_label }}</span>
                        @else
                            <span class="badge bg-success fs-6">{{ $task->status_label }}</span>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <strong class="text-muted">Приоритет:</strong><br>
                        @if($task->priority === \App\Models\Task::PRIORITY_LOW)
                            <span class="badge bg-info text-dark fs-6">{{ $task->priority_label }}</span>
                        @elseif($task->priority === \App\Models\Task::PRIORITY_MEDIUM)
                            <span class="badge bg-warning text-dark fs-6">{{ $task->priority_label }}</span>
                        @else
                            <span class="badge bg-danger fs-6">{{ $task->priority_label }}</span>
                        @endif
                    </div>
                </div>

                <hr>

                <div class="mb-3">
                    <strong class="text-muted"><i class="bi bi-text-paragraph me-1"></i>Описание:</strong>
                    <p class="mt-2">{{ $task->description ?? 'Описание отсутствует' }}</p>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong class="text-muted"><i class="bi bi-person me-1"></i>Создатель:</strong><br>
                        {{ $task->creator->name }}
                    </div>
                    <div class="col-md-6">
                        <strong class="text-muted"><i class="bi bi-person-check me-1"></i>Исполнитель:</strong><br>
                        {{ $task->assignee?->name ?? 'Не назначен' }}
                    </div>
                </div>

                @if($task->deadline)
                <hr>

                <div class="mb-3">
                    <strong class="text-muted"><i class="bi bi-calendar-event me-1"></i>Дедлайн:</strong><br>
                    <span class="fs-5">{{ $task->deadline->format('d.m.Y') }}</span>
                    @if($task->deadline->isPast())
                        <span class="badge bg-danger ms-2">Просрочен</span>
                    @elseif($task->deadline->diffInDays() <= 3)
                        <span class="badge bg-warning text-dark ms-2">Скоро истекает</span>
                    @endif
                </div>
                @endif

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <strong class="text-muted"><i class="bi bi-calendar-plus me-1"></i>Создано:</strong><br>
                        {{ $task->created_at->format('d.m.Y H:i') }}
                    </div>
                    <div class="col-md-6">
                        <strong class="text-muted"><i class="bi bi-calendar-check me-1"></i>Обновлено:</strong><br>
                        {{ $task->updated_at->format('d.m.Y H:i') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Комментарии -->
        <div class="card shadow mt-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">
                    <i class="bi bi-chat-dots me-2"></i>Комментарии ({{ $task->comments->count() }})
                </h5>
            </div>
            <div class="card-body">
                <!-- Форма добавления комментария -->
                <form action="{{ route('comments.store', $task) }}" method="POST" class="mb-4">
                    @csrf
                    <div class="mb-3">
                        <label for="message" class="form-label">Добавить комментарий:</label>
                        <textarea 
                            id="message" 
                            name="message" 
                            class="form-control @error('message') is-invalid @enderror" 
                            rows="3" 
                            placeholder="Введите ваш комментарий..."
                            required
                        >{{ old('message') }}</textarea>
                        @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-info">
                        <i class="bi bi-send me-1"></i>Отправить
                    </button>
                </form>

                <hr>

                <!-- Список комментариев -->
                @forelse($task->comments as $comment)
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <strong class="text-primary">{{ $comment->user->name }}</strong>
                                    <small class="text-muted ms-2">
                                        <i class="bi bi-clock me-1"></i>{{ $comment->created_at->diffForHumans() }}
                                    </small>
                                </div>
                                @can('delete', $comment)
                                    <form action="{{ route('comments.destroy', [$task, $comment]) }}" method="POST" onsubmit="return confirm('Удалить комментарий?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Удалить">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endcan
                            </div>
                            <p class="mt-2 mb-0">{{ $comment->message }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-chat-dots display-4 mb-2"></i>
                        <p>Комментариев пока нет. Будьте первым!</p>
                    </div>
                @endforelse
            </div>
            <div class="card-footer bg-light">
                <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Назад к списку
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
