<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'min:2', 'max:120'],
            'customer_email' => ['required', 'email:rfc', 'max:160'],
            'customer_whatsapp' => ['required', 'string', 'min:9', 'max:40'],
            'business_name' => ['nullable', 'string', 'max:140'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer_name.required' => 'Nama pemesan wajib diisi.',
            'customer_email.required' => 'Email pengiriman lisensi wajib diisi.',
            'customer_email.email' => 'Format email pemesan tidak valid.',
            'customer_whatsapp.required' => 'Nomor WhatsApp aktif wajib diisi untuk konfirmasi pesanan.',
            'customer_whatsapp.min' => 'Nomor WhatsApp minimal 9 digit.',
        ];
    }
}
