<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePolWordRequest extends FormRequest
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
            'name' => 'required|string|min:1|max:55|regex:/^[a-zA-Ząęćńóśźżł]+$/|unique:pol_words,name',
            'speechpart_id' => 'required',
            'sound' => 'nullable|file|max:2000|mimes:mp3',
            'note' =>'nullable',
            'transscript' => 'nullable|regex:^[а-яА-ЯёЁ]+$',
            'translate' => 'required|string|min:1|max:55|regex:^[а-яА-ЯёЁ]+$'
        ];
    }
}
