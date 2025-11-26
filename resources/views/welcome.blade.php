@extends('layouts.app')

@section('title', 'Главная')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold text-primary mb-3">
                <i class="bi bi-check2-circle"></i> Добро пожаловать!
            </h1>
            
            @auth
                <p class="lead text-muted mb-4">
                    Привет, <strong>{{ Auth::user()->name }}</strong>!
                </p>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    Вы успешно авторизованы в системе.
                </div>
                <div class="d-flex gap-3 justify-content-center mt-4">
                    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">
                        <i class="bi bi-speedometer2 me-2"></i>Панель пользователя
                    </a>
                    <a href="{{ route('tasks.create') }}" class="btn btn-success btn-lg">
                        <i class="bi bi-plus-circle me-2"></i>Создать задачу
                    </a>
                </div>
            @else
                <p class="lead text-muted mb-4">
                    Система управления задачами на Laravel 11
                </p>
                <div class="d-flex gap-3 justify-content-center">
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Войти
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">
                        <i class="bi bi-person-plus me-2"></i>Регистрация
                    </a>
                </div>
            @endauth
        </div>

        @if (!Auth::check())
        <div class="card shadow mt-5">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Тестовые пользователи</h5>
            </div>
            <div class="card-body">
                <p class="mb-3">Для входа используйте следующие данные:</p>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th><i class="bi bi-envelope me-1"></i>Email</th>
                                <th><i class="bi bi-key me-1"></i>Пароль</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><code>admin@example.com</code></td>
                                <td><code>password</code></td>
                            </tr>
                            <tr>
                                <td><code>john@example.com</code></td>
                                <td><code>password</code></td>
                            </tr>
                            <tr>
                                <td><code>jane@example.com</code></td>
                                <td><code>password</code></td>
                            </tr>
                            <tr>
                                <td><code>bob@example.com</code></td>
                                <td><code>password</code></td>
                            </tr>
                            <tr>
                                <td><code>alice@example.com</code></td>
                                <td><code>password</code></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
