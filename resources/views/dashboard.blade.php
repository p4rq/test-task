@extends('layouts.app')

@section('title', 'Панель пользователя')

@section('content')
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="bi bi-speedometer2 me-2"></i>Панель пользователя
        </h2>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center">
                <div class="display-4 text-primary mb-3">
                    <i class="bi bi-person-circle"></i>
                </div>
                <h5 class="card-title">{{ Auth::user()->name }}</h5>
                <p class="text-muted">{{ Auth::user()->email }}</p>
                <hr>
                <p class="text-muted small mb-0">
                    <i class="bi bi-calendar-event me-1"></i>
                    Зарегистрирован: {{ Auth::user()->created_at->format('d.m.Y') }}
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm h-100 border-success">
            <div class="card-body text-center">
                <div class="display-4 text-success mb-3">
                    <i class="bi bi-plus-circle"></i>
                </div>
                <h5 class="card-title">Создать задачу</h5>
                <p class="text-muted">Добавьте новую задачу в систему</p>
                <a href="{{ route('tasks.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-lg me-2"></i>Создать
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm h-100 border-info">
            <div class="card-body text-center">
                <div class="display-4 text-info mb-3">
                    <i class="bi bi-list-task"></i>
                </div>
                <h5 class="card-title">Мои задачи</h5>
                <p class="text-muted">Просмотр всех ваших задач</p>
                <a href="{{ route('tasks.index') }}" class="btn btn-info text-white">
                    <i class="bi bi-eye me-2"></i>Просмотреть
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-graph-up me-2"></i>Быстрые действия</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    <a href="{{ route('tasks.create') }}" class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between align-items-center">
                            <div>
                                <i class="bi bi-plus-circle text-success me-2"></i>
                                <strong>Создать новую задачу</strong>
                            </div>
                            <i class="bi bi-chevron-right"></i>
                        </div>
                    </a>
                    <a href="{{ route('tasks.index') }}" class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between align-items-center">
                            <div>
                                <i class="bi bi-list-task text-info me-2"></i>
                                <strong>Просмотреть все задачи</strong>
                            </div>
                            <i class="bi bi-chevron-right"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
