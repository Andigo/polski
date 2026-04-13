<?php

namespace App\Http\Requests\Alfabet;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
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
            'title' => 'required|string|min:3|max:55',
            'boot_class' => 'required|string' ,
            'order' => 'required|unique:categories,order,' . $this->category->id           
        ];
    }

    public function messages()
    {
        return [
            'required' => 'Поле обязательно для заполнения',
            'min' => 'Поле должно содержать минимум :min символа',
            'max' => 'Поле должно содержать не более :max символов',
            'unique' => 'Значение уже существует'
        ];
    }
}
