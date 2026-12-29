<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreJobApplicationRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'job_posting_id' => ['required', 'integer', 'exists:job_postings,id'],
            'full_name' => ['required', 'string', 'max:150'],
            'birth_info' => ['nullable', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:30'],
            'location' => ['nullable', 'string', 'max:120'],
            'education' => ['nullable', 'string', 'max:30'],
            'experience' => ['nullable', 'string', 'max:30'],
            'about' => ['nullable', 'string', 'max:3000'],
            'documents' => ['nullable', 'array', 'max:8'],
            'documents.*' => ['file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
            'consent' => ['accepted'],
            'website' => ['prohibited'], // honeypot
        ];
    }

    public function attributes(): array
    {
        return [
            'job_posting_id' => 'posisi', 'full_name' => 'nama lengkap', 'phone' => 'nomor telepon',
            'documents.*' => 'dokumen', 'consent' => 'pernyataan kebenaran data',
        ];
    }
}
