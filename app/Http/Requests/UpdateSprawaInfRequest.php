<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSprawaInfRequest extends FormRequest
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
            'sprawa_id' => 'required',
            'object_id' => 'required',
            'table1'=> 'required|string|min:1|max:130',
            'table2'=> 'required|string|min:1|max:130',
            'table3'=> 'required|string|min:1|max:130',
            'table4'=> 'required|string|min:1|max:130',
            'table5'=> 'required|string|min:1|max:130',
            'table6'=> 'required|string|min:1|max:130',
            'note'=> 'nullable',
            'example'=> 'nullable',
            'imoptant'=> 'nullable',
        ];
    }
}
