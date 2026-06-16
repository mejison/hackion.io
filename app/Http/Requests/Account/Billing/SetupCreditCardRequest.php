<?php

namespace App\Http\Requests\Account\Billing;

use Illuminate\Foundation\Http\FormRequest;

class SetupCreditCardRequest extends FormRequest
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
            'setup_intent' => 'required',
        ];
    }
}
