<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CourseUpdateRequest extends FormRequest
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
        $course = $this->route()->parameter('course');

        $rules = [
            'title' => 'required',
            'category_id' => 'required',
            'level_id' => 'required',
            'points' => 'required',
            'short_description' => 'required',
            'full_description' => 'required',
            'active' => 'required',
            'slug' => 'required|unique:courses,slug,'.$course->id,
        ];
        $rules['image'] = ['image'];

        if (empty($course->picture)) {
            $rules['image'][] = 'required';
        }

        return $rules;
    }
}
