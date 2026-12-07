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

    protected function getRedirectUrl(): string
    {
        return route('contact.index').'#konsultasi';
    }

    protected function prepareForValidation(): void
    {
        $cleanString = static function (mixed $value): ?string {
            if (! is_string($value)) {
                return null;
            }

            $trimmed = trim(strip_tags($value));

            return $trimmed === '' ? null : $trimmed;
        };

        $topic = $cleanString($this->input('topic'));
        $serviceType = $cleanString($this->input('service_type'));

        if ($topic === null) {
            $topic = $serviceType === 'ready-to-use' ? 'pertanyaan-produk' : 'konsultasi-bisnis';
        }

        $this->merge([
            'name' => $cleanString($this->input('name')),
            'email' => $cleanString($this->input('email')),
            'whatsapp' => $cleanString($this->input('whatsapp')),
            'company' => $cleanString($this->input('company')),
            'topic' => $topic,
            'service_type' => $serviceType,
            'product_interest' => $cleanString($this->input('product_interest')),
            'project_title' => $cleanString($this->input('project_title')),
            'reference_url' => $cleanString($this->input('reference_url')),
            'timeline' => $cleanString($this->input('timeline')),
            'preferred_contact_time' => $cleanString($this->input('preferred_contact_time')),
            'source_context' => $cleanString($this->input('source_context')),
            'message' => $cleanString($this->input('message')),
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'website_confirm' => ['nullable', 'max:0'],
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'whatsapp' => ['nullable', 'string', 'min:8', 'max:40', 'regex:/^[0-9+\-\s()]{8,40}$/'],
            'company' => ['nullable', 'string', 'max:120'],
            'topic' => ['required', 'string', 'in:pertanyaan-produk,konsultasi-bisnis,lisensi-agensi,dukungan-teknis'],
            'service_type' => ['nullable', 'string', 'in:ready-to-use,custom-development,belum-menentukan'],
            'product_interest' => ['nullable', 'string', 'max:120'],
            'project_title' => ['nullable', 'string', 'max:160'],
            'reference_url' => ['nullable', 'url:http,https', 'max:255'],
            'timeline' => ['nullable', 'string', 'in:belum-menentukan,secepatnya,1-3-bulan,3-6-bulan,fleksibel'],
            'preferred_contact_time' => ['nullable', 'string', 'in:belum-menentukan,pagi,siang-sore'],
            'source_context' => ['nullable', 'string', 'max:120'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'website_confirm.max' => 'Permintaan tidak dapat diproses.',
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal terdiri dari 2 karakter.',
            'name.max' => 'Nama lengkap maksimal 120 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Alamat email maksimal 160 karakter.',
            'whatsapp.min' => 'Nomor WhatsApp minimal 8 karakter.',
            'whatsapp.max' => 'Nomor WhatsApp maksimal 40 karakter.',
            'whatsapp.regex' => 'Nomor WhatsApp hanya boleh berisi angka, spasi, tanda +, tanda hubung, atau tanda kurung.',
            'topic.required' => 'Pilih topik keperluan terlebih dahulu.',
            'topic.in' => 'Topik yang dipilih tidak valid.',
            'service_type.in' => 'Jenis pendekatan layanan tidak valid.',
            'reference_url.url' => 'URL referensi harus diawali http:// atau https:// yang valid.',
            'reference_url.max' => 'URL referensi maksimal 255 karakter.',
            'timeline.in' => 'Target waktu pengerjaan tidak valid.',
            'preferred_contact_time.in' => 'Preferensi waktu dihubungi tidak valid.',
            'message.required' => 'Deskripsi kebutuhan atau pertanyaan wajib diisi.',
            'message.min' => 'Jelaskan kebutuhan Anda minimal 10 karakter agar tim kami dapat memahami konteksnya.',
            'message.max' => 'Deskripsi kebutuhan maksimal 2000 karakter.',
        ];
    }
}
