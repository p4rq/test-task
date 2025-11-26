<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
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
            'message' => ['required', 'string', 'max:2000'],
        ];
    }

    /**
     * Получить сообщения об ошибках валидации.
     */
    public function messages(): array
    {
        return [
            'message.required' => 'Сообщение комментария обязательно для заполнения',
            'message.max' => 'Сообщение не должно превышать 2000 символов',
        ];
    }
}
