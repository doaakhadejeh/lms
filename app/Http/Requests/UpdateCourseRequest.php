<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCourseRequest extends FormRequest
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
            'title'=> 'sometimes|string|max:50',
            'description'=> 'sometimes|string|max:200',
            'image'=> 'sometimes|image|mimes:png,jpg,jpeg,gif,webp|max:2048',
            'price'=> 'sometimes|numeric|min:0',
            'status'=> 'sometimes|in:draft,published',
        ];
    }
}
