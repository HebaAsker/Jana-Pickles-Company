<?php

namespace App\Http\Requests\payments;

use Illuminate\Foundation\Http\FormRequest;

class StorePaymentRequest extends FormRequest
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
            'client_id' => 'required|exists:clients,id',
            'category_id' => 'required|exists:categories,id',
            'service_id' => 'required|exists:services,id',
            'price' => 'required|min:1',
        ];
    }
    public function attributes()
    {
        return [
            'client_id' => __('keywords.payment.client_name'),
            'category_id' => __('keywords.payment.category_name'),
            'service_id' => __('keywords.payment.service_name'),
            'price' => __('keywords.payment.price'),
        ];
    }
}
