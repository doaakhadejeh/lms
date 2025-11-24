<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorecourseRequest extends FormRequest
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
            'title'=> 'required|string|max:50',
            'description'=> 'required|string|max:200',
            'image'=> 'required|image|mimes:png,jpg,jpeg,gif,webp|max:2048',
            'price'=> 'required|numeric|min:0',
            'status'=> 'in:draft,published',
        ];
    }
}
