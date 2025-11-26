<?php

namespace App\Http\Requests;

use App\Models\Task;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in([Task::STATUS_NEW, Task::STATUS_IN_PROGRESS, Task::STATUS_DONE])],
            'priority' => ['required', Rule::in([Task::PRIORITY_LOW, Task::PRIORITY_MEDIUM, Task::PRIORITY_HIGH])],
            'assignee_id' => ['nullable', 'exists:users,id'],
            'deadline' => ['nullable', 'date', 'after_or_equal:today'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Название задачи обязательно для заполнения',
            'title.max' => 'Название не должно превышать 255 символов',
            'status.required' => 'Статус обязателен для заполнения',
            'status.in' => 'Некорректный статус',
            'priority.required' => 'Приоритет обязателен для заполнения',
            'priority.in' => 'Некорректный приоритет',
            'assignee_id.exists' => 'Выбранный исполнитель не существует',
            'deadline.date' => 'Некорректный формат даты',
            'deadline.after_or_equal' => 'Дедлайн не может быть в прошлом',
        ];
    }
}
