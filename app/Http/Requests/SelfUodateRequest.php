<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class SelfUodateRequest extends FormRequest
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
        $id = Auth::user()->id;
        return [
                'name' => 'required|string|min:3|max:255',
                'email' => 'required|string|email|max:255|unique:users,email,' . $id,
                'phone' => 'nullable|string|max:14|min:5|phone|unique:users,phone,' . $id,
                'password' => 'required|string|min:8',            
        ];
    }

    public function messages(){
        return[
            'required' => 'Поле обязательно для заполнения',
            'min' => 'Минимальное количество символов :min',
            'max' => 'Максимальное количество символов :max',
            'unique' => 'Поле должно быть уникальным. Кто-то уже зарегистрирован с этими данными',
            'email' => 'Некорректный email',
            'phone.phone' => 'Номер телефона введен не корректно',
            'phone.string' => 'Номер не корректен',
        ];
    }
}
