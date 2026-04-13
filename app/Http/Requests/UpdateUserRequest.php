<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $this->user->id,
            'phone' => 'nullable|string|max:14|min:5|phone|unique:users,phone,' . $this->user->id,
            'password' => 'required|string|min:8',
        ];
    }

    public function messages(){
        return[
            'required' => 'Поле обязательно для заполнения',
            'min' => 'Минимальное количество символов :min',
            'max' => 'Максимальное количество символов :max',
            'unique' => 'Поле должно быть уникальным',
            'email' => 'Некорректный email',
            'phone.phone' => 'Номер телефона введен не корректно',
            'phone.string' => 'Номер не корректен',
        ];
    }
}
