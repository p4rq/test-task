@extends('layouts.app')

@section('title', 'Редактировать задачу')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-warning">
                <h4 class="mb-0">
                    <i class="bi bi-pencil me-2"></i>Редактировать задачу
                </h4>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('tasks.update', $task) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label">Название задачи <span class="text-danger">*</span></label>
                        <input 
                            type="text" 
                            id="title" 
                            name="title" 
                            class="form-control @error('title') is-invalid @enderror" 
                            value="{{ old('title', $task->title) }}" 
                            required
                        >
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Описание</label>
                        <textarea 
                            id="description" 
                            name="description" 
                            class="form-control @error('description') is-invalid @enderror" 
                            rows="5"
                        >{{ old('description', $task->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Статус <span class="text-danger">*</span></label>
                            <select 
                                id="status" 
                                name="status" 
                                class="form-select @error('status') is-invalid @enderror"
                                required
                            >
                                @foreach(\App\Models\Task::getStatuses() as $value => $label)
                                    <option value="{{ $value }}" {{ old('status', $task->status) == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="priority" class="form-label">Приоритет <span class="text-danger">*</span></label>
                            <select 
                                id="priority" 
                                name="priority" 
                                class="form-select @error('priority') is-invalid @enderror"
                                required
                            >
                                @foreach(\App\Models\Task::getPriorities() as $value => $label)
                                    <option value="{{ $value }}" {{ old('priority', $task->priority) == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('priority')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="assignee_id" class="form-label">Назначить исполнителя</label>
                            <select 
                                id="assignee_id" 
                                name="assignee_id" 
                                class="form-select @error('assignee_id') is-invalid @enderror"
                            >
                                <option value="">Не назначено</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('assignee_id', $task->assignee_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('assignee_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="deadline" class="form-label">Дедлайн</label>
                            <input 
                                type="date" 
                                id="deadline" 
                                name="deadline" 
                                class="form-control @error('deadline') is-invalid @enderror" 
                                value="{{ old('deadline', $task->deadline?->format('Y-m-d')) }}"
                                min="{{ date('Y-m-d') }}"
                            >
                            @error('deadline')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-check-circle me-2"></i>Сохранить изменения
                        </button>
                        <a href="{{ route('tasks.show', $task) }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle me-2"></i>Отмена
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
