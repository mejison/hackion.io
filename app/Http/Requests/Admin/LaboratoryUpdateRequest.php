<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class LaboratoryUpdateRequest extends FormRequest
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
        $laboratory = $this->route()->parameter('laboratory');

        $rules = [
            'title' => 'required',
            'active' => 'required',
            'os' => 'required',
            'challenge_id' => 'required',
            'points' => 'required',
            'category_id' => 'required',
            'difficulty' => 'required',
            'short_description' => 'required',
            'full_description' => 'required',
            'slug' => 'required|unique:laboratories,slug,'.$laboratory->id,
        ];

        $rules['image'] = ['image'];

        if (empty($laboratory->picture)) {
            $rules['image'][] = 'required';
        }

        return $rules;
    }
}
