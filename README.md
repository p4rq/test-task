# Тестовое задание Laravel 11

Система управления задачами с авторизацией, комментариями и фильтрацией.

## Быстрый старт

```bash
composer install

cp .env.example .env
php artisan key:generate

# Создайте БД: test_task
# Настройте .env: DB_DATABASE=test_task, DB_USERNAME=root, DB_PASSWORD=ваш_пароль

php artisan migrate
php artisan db:seed

# Запуск
php artisan serve
```

Откройте: http://localhost:8000

## Тестовые аккаунты

Все пароли: `password`

- admin@example.com
- john@example.com  
- jane@example.com
- bob@example.com
- alice@example.com

## Функционал

### Авторизация
- Регистрация / Вход / Выход
- Валидация форм

### Задачи
- **Создание, просмотр, редактирование, удаление**
- **Поля:** название, описание, статус, приоритет, исполнитель, дедлайн
- **Фильтры:** по статусу и приоритету
- **Права:** редактировать/удалять может только автор

### Комментарии
- Добавление к задачам
- Удаление только автором
- Отображение времени ("5 минут назад")

## Структура проекта

```
app/
├── Models/
│   ├── User.php           
│   ├── Task.php           
│   └── Comment.php        
├── Controllers/
│   ├── AuthController.php      
│   ├── TaskController.php      # CRUD задач
│   └── CommentController.php   
├── Requests/
│   ├── RegisterRequest.php
│   ├── LoginRequest.php
│   ├── StoreTaskRequest.php
│   ├── UpdateTaskRequest.php
│   └── StoreCommentRequest.php
└── Policies/
    ├── TaskPolicy.php         # Права доступа к задачам
    └── CommentPolicy.php      # Права доступа к комментариям

resources/views/
├── layouts/app.blade.php      # Основной шаблон
├── auth/                      # Формы входа/регистрации
├── tasks/                     # Управление задачами
└── dashboard.blade.php        # Панель пользователя

database/
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php
│   ├── 0001_01_01_000001_create_cache_table.php
│   ├── 0001_01_01_000002_create_jobs_table.php
│   ├── 2025_11_26_123935_create_tasks_table.php
│   ├── 2025_11_26_124529_add_deadline_to_tasks_table.php
│   ├── 2025_11_26_124909_update_tasks_status_enum.php
│   └── 2025_11_26_130252_create_comments_table.php
└── seeders/
    ├── DatabaseSeeder.php
    ├── UserSeeder.php         
    ├── TaskSeeder.php         
    └── CommentSeeder.php      
```

## Основные маршруты

```
GET  /                  Главная
GET  /login             Вход
GET  /register          Регистрация
GET  /dashboard         Панель пользователя
GET  /tasks             Список задач
GET  /tasks/create      Создать задачу
GET  /tasks/{id}        Просмотр задачи
POST /tasks/{id}/comments  Добавить комментарий
DELETE /tasks/{task}/comments/{comment} Удалить комментарий
```

## Технологии

- Laravel 11
- PHP 8.2+
- MySQL 5.7+
- Bootstrap 5.3
- Blade Templates
