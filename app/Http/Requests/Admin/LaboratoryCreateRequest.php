<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class LaboratoryCreateRequest extends FormRequest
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
            'active' => 'required',
            'os' => 'required',
            'challenge_id' => 'required',
            'points' => 'required',
            'category_id' => 'required',
            'difficulty' => 'required',
            'image' => 'required|image',
            'short_description' => 'required',
            'full_description' => 'required',
        ];
    }
}
