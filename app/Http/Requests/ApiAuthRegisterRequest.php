<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApiAuthRegisterRequest extends FormRequest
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
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
        ];
    }

    public function messages()
    {
        return [
            'name.required'     => 'Введите Имя',
            'name.max'          => 'Максимальное значение имени - :max символов',
            'email.required'    => 'Введите Email',
            'email.email'       => 'Email введён некорректно или не существует',
            'email.unique'      => 'Email `:input` уже есть в системе',
            'email.max'         => 'Максимальное значение email - :max символов',
            'password.required' => 'Введите Пароль',
            'password.min'      => 'Минимальная длина пароля - :min символов',
        ];
    }
}
