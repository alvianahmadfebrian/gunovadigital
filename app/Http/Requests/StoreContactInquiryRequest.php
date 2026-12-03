<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreContactInquiryRequest extends FormRequest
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
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'whatsapp' => ['nullable', 'string', 'min:8', 'max:40'],
            'company' => ['nullable', 'string', 'max:120'],
            'topic' => ['required', 'string', 'in:pertanyaan-produk,konsultasi-bisnis,lisensi-agensi,dukungan-teknis'],
            'product_interest' => ['nullable', 'string', 'max:120'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama minimal terdiri dari 2 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'whatsapp.min' => 'Nomor WhatsApp minimal 8 digit.',
            'topic.required' => 'Pilih topik keperluan terlebih dahulu.',
            'topic.in' => 'Topik yang dipilih tidak valid.',
            'message.required' => 'Pesan atau ringkasan kebutuhan wajib diisi.',
            'message.min' => 'Jelaskan kebutuhan Anda minimal 10 karakter agar tim kami dapat merespons secara tepat.',
        ];
    }
}
