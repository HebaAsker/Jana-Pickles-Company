<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClientRequest extends FormRequest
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
            'phone' => ['required', 'regex:/^(\+201|01|00201|201)[0-2,5]{1}[0-9]{8}$/', 'unique:clients,phone,' . $this->client->id],
        ];
    }
    public function attributes(): array
    {
        return [
            'name' => __('keywords.client.name'),
            'address' => __('keywords.client.address'),
            'phone' => __('keywords.client.phone'),
        ];
    }
}
