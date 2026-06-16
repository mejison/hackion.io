<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BlogPostUpdateRequest extends FormRequest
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
        $blogPost = $this->route()->parameter('post');

        $rules = [
            'title' => 'required',
            'category_id' => 'required',
            'minutes_to_read' => 'required',
            'short_description' => 'required',
            'full_description' => 'required',
            'active' => 'required',
            'featured' => 'required',
            'slug' => 'required|unique:blog_posts,slug,'.$blogPost->id,
        ];
        $rules['image'] = ['image'];

        if (empty($blogPost->picture)) {
            $rules['image'][] = 'required';
        }

        return $rules;
    }
}
