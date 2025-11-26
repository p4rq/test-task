@extends('layouts.app')

@section('title', 'Мои задачи')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2>
                <i class="bi bi-list-task me-2"></i>Мои задачи
            </h2>
            <a href="{{ route('tasks.create') }}" class="btn btn-success">
                <i class="bi bi-plus-circle me-2"></i>Создать задачу
            </a>
        </div>
    </div>
</div>

<!-- Фильтры -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <form method="GET" action="{{ route('tasks.index') }}" class="row g-3">
                    <div class="col-md-4">
                        <label for="status" class="form-label">
                            <i class="bi bi-funnel me-1"></i>Фильтр по статусу
                        </label>
                        <select name="status" id="status" class="form-select">
                            <option value="">Все статусы</option>
                            @foreach(\App\Models\Task::getStatuses() as $value => $label)
                                <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="priority" class="form-label">
                            <i class="bi bi-funnel me-1"></i>Фильтр по приоритету
                        </label>
                        <select name="priority" id="priority" class="form-select">
                            <option value="">Все приоритеты</option>
                            @foreach(\App\Models\Task::getPriorities() as $value => $label)
                                <option value="{{ $value }}" {{ request('priority') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i>Применить
                        </button>
                        <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle me-1"></i>Сбросить
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Список задач -->
<div class="row">
    <div class="col-12">
        @if($tasks->isEmpty())
            <div class="card shadow">
                <div class="card-body text-center py-5">
                    <i class="bi bi-inbox display-1 text-muted mb-3"></i>
                    <p class="text-muted mb-3">Задачи не найдены</p>
                    <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-2"></i>Создать первую задачу
                    </a>
                </div>
            </div>
        @else
            <div class="card shadow">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Название</th>
                                    <th>Статус</th>
                                    <th>Приоритет</th>
                                    <th>Создатель</th>
                                    <th>Исполнитель</th>
                                    <th>Дедлайн</th>
                                    <th>Действия</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tasks as $task)
                                    <tr>
                                        <td>
                                            <a href="{{ route('tasks.show', $task) }}" class="text-decoration-none fw-semibold">
                                                {{ $task->title }}
                                            </a>
                                        </td>
                                        <td>
                                            @if($task->status === \App\Models\Task::STATUS_NEW)
                                                <span class="badge bg-secondary">{{ $task->status_label }}</span>
                                            @elseif($task->status === \App\Models\Task::STATUS_IN_PROGRESS)
                                                <span class="badge bg-primary">{{ $task->status_label }}</span>
                                            @else
                                                <span class="badge bg-success">{{ $task->status_label }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($task->priority === \App\Models\Task::PRIORITY_LOW)
                                                <span class="badge bg-info text-dark">{{ $task->priority_label }}</span>
                                            @elseif($task->priority === \App\Models\Task::PRIORITY_MEDIUM)
                                                <span class="badge bg-warning text-dark">{{ $task->priority_label }}</span>
                                            @else
                                                <span class="badge bg-danger">{{ $task->priority_label }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $task->creator->name }}</td>
                                        <td>{{ $task->assignee?->name ?? '—' }}</td>
                                        <td>
                                            @if($task->deadline)
                                                {{ $task->deadline->format('d.m.Y') }}
                                                @if($task->deadline->isPast())
                                                    <i class="bi bi-exclamation-triangle-fill text-danger" title="Просрочен"></i>
                                                @endif
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ route('tasks.show', $task) }}" class="btn btn-outline-primary" title="Просмотр">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                @can('update', $task)
                                                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-outline-warning" title="Редактировать">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                @endcan
                                                @can('delete', $task)
                                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline" onsubmit="return confirm('Вы уверены?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger" title="Удалить">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Пагинация -->
            <div class="mt-4">
                {{ $tasks->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

