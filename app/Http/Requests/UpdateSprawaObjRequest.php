<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSprawaObjRequest extends FormRequest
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
            'title'=> 'required|string|min:1|max:30',
            'name'=> 'required|string|min:1|max:50',
            'data'=> 'required|string|min:1|max:10|unique:sprawa_objs,data,' . $this->sprawa_obj->id,
            'order'=> 'required|numeric|min:1|max:10',
        ];
    }
}
