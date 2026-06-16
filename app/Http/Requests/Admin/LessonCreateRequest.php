<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class LessonCreateRequest extends FormRequest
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
            'title' => 'required',
            'duration_minutes' => 'required',
            'section_id' => 'required',
            'active' => 'required',
            'type' => 'required|in:text,video,quiz',
            'video_url' => 'required_if:type,video',
            'description' => 'required',
            'is_preview' => 'required',
            'picture' => 'required_if:type,text',
        ];
    }
}
