<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLessonRequest extends FormRequest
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
            "title"=>'sometimes|string|max:50',
            "content"=>'sometimes|string|max:200',
            "order"=>'sometimes|integer',
            "video_url"=>'sometimes|file|mimetypes:video/mp4,video/x-msvideo,video/quicktime',
            'status'=> 'in:draft,published',
        ];
    }
}
