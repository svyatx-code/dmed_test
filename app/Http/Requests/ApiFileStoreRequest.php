<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApiFileStoreRequest extends FormRequest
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
            'file'    => 'required|file|image|mimes:jpg,jpeg,png|max:5120',
            'user_id' => 'missing',
        ];
    }

    public function messages()
    {
        return [
            'file.required'   => 'Файл обязателен',
            'file.image'      => 'Файл не является изображением',
            'file.mimes'      => 'Файл должен быть в формате jpg, jpeg, png',
            'file.max'        => 'Максимальный вес файла :max кб',
            'user_id.missing' => 'Заполните поле в верном формате',
        ];
    }
}
