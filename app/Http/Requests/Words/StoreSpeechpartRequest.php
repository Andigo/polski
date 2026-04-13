<?php

namespace App\Http\Requests\Words;

use Illuminate\Foundation\Http\FormRequest;

class StoreSpeechpartRequest extends FormRequest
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
                'rus' => 'required|string|min:3|max:55',
                'pol' => 'required|string|min:3|max:55',
                'rus_question'=> 'required|string|min:3|max:155',
                'pol_question'=> 'required|string|min:3|max:155',
                'slug' => 'required|string|min:3|max:55|unique:speechparts,slug',
                'note' => 'nullable',
                'color' => 'required|string',
               ];
    }
}
