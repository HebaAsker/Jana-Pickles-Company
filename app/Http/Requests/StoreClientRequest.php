<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientRequest extends FormRequest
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
            'name' => 'required|string',
            'address' => 'string|nullable',
            'phone' => ['required', 'unique:clients', 'regex:/^(\+201|01|00201|201)[0-2,5]{1}[0-9]{8}$/'],
        ];
    }
    public function attributes(): array
    {
        return [
            'name' => __('keywords.client.name'),
            'phone' => __('keywords.client.phone'),
            'address' => __('keywords.client.address'),
        ];
    }
}
