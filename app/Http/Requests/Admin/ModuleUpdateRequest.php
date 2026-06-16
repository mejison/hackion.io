<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ModuleUpdateRequest extends FormRequest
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
        $module = $this->route()->parameter('module');

        $rules = [
            'title' => 'required',
            'course_id' => 'required',
            'category_id' => 'required',
            'level_id' => 'required',
            'duration_minutes' => 'required',
            'short_description' => 'required',
            'full_description' => 'required',
            'active' => 'required',
            'slug' => 'required|unique:modules,slug,'.$module->id,
        ];

        $rules['image'] = ['image'];

        if (empty($module->picture)) {
            $rules['image'][] = 'required';
        }

        return $rules;
    }
}
