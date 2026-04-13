<?php

namespace App\Http\Requests\Alfabet;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLetterRequest extends FormRequest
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
            'write' => 'required|min:1|max:5',
            'prononce' => 'required|min:1|max:8',
            'description' => 'required|min:5|max:125',
            'example' => 'required|min:3|max:75',
            'mark' => 'required|min:1|max:5',
            'slug' => 'required|min:1|max:25|regex:/^[A-Za-z0-9-]+$/|unique:letters,slug,' . $this->letter->id,
            'title'=> 'required|string|min:1|max:3',
            'sound' => 'mimes:application/octet-stream,audio/mpeg,mpga,mp3,wav|max:2000',
            'exsound' => 'mimes:application/octet-stream,audio/mpeg,mpga,mp3,wav|max:3000'
        ];
    }
    public function messages(){
        return[
            'required' => 'Поле обязательно для заполнения',
            'min' => 'Минимальное количество символов :min',
            'max' => 'Максимальное количество символов :max',
            'unique' => 'Поле должно быть уникальным',
            'mimes' => "Несоответствующий тип файла",
            'sound.max' => "Слишком продолжительный файл",
            'exsound.max' => "Слишком продолжительный файл"
        ];
    }
}
