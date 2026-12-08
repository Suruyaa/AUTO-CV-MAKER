<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExportCvRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'design' => ['required', 'array'],
            'design.template' => ['required', 'string', Rule::in(['ats-classic', 'modern-two-column', 'minimalist-executive'])],
            'design.accent_color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'design.font' => ['required', 'string', Rule::in(['sans', 'serif', 'clean'])],

            'personal' => ['required', 'array'],
            'personal.full_name' => ['required', 'string', 'max:120'],
            'personal.headline' => ['nullable', 'string', 'max:150'],
            'personal.email' => ['nullable', 'string', 'max:120'],
            'personal.phone' => ['nullable', 'string', 'max:40'],
            'personal.location' => ['nullable', 'string', 'max:120'],
            'personal.linkedin' => ['nullable', 'string', 'max:180'],
            'personal.website' => ['nullable', 'string', 'max:180'],
            'personal.summary' => ['nullable', 'string', 'max:2000'],
            'personal.photo' => [
                'nullable',
                'string',
                'max:2800000',
                'regex:/^(|data:image\/(png|jpe?g|webp);base64,[A-Za-z0-9+\/=]+)$/',
            ],

            'experiences' => ['nullable', 'array', 'max:20'],
            'experiences.*.position' => ['nullable', 'string', 'max:120'],
            'experiences.*.company' => ['nullable', 'string', 'max:120'],
            'experiences.*.location' => ['nullable', 'string', 'max:120'],
            'experiences.*.period' => ['nullable', 'string', 'max:80'],
            'experiences.*.description' => ['nullable', 'string', 'max:2000'],

            'educations' => ['nullable', 'array', 'max:10'],
            'educations.*.degree' => ['nullable', 'string', 'max:120'],
            'educations.*.institution' => ['nullable', 'string', 'max:150'],
            'educations.*.period' => ['nullable', 'string', 'max:80'],
            'educations.*.gpa' => ['nullable', 'string', 'max:40'],
            'educations.*.notes' => ['nullable', 'string', 'max:500'],

            'skills' => ['nullable', 'array', 'max:40'],
            'skills.*.name' => ['nullable', 'string', 'max:80'],
            'skills.*.level' => ['nullable', 'string', 'max:40'],

            'projects' => ['nullable', 'array', 'max:15'],
            'projects.*.name' => ['nullable', 'string', 'max:120'],
            'projects.*.role' => ['nullable', 'string', 'max:80'],
            'projects.*.period' => ['nullable', 'string', 'max:60'],
            'projects.*.link' => ['nullable', 'string', 'max:180'],
            'projects.*.description' => ['nullable', 'string', 'max:1000'],

            'certifications' => ['nullable', 'array', 'max:15'],
            'certifications.*.name' => ['nullable', 'string', 'max:150'],
            'certifications.*.issuer' => ['nullable', 'string', 'max:120'],
            'certifications.*.year' => ['nullable', 'string', 'max:30'],

            'languages' => ['nullable', 'array', 'max:10'],
            'languages.*.name' => ['nullable', 'string', 'max:60'],
            'languages.*.level' => ['nullable', 'string', 'max:60'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'personal.full_name.required' => 'Nama lengkap wajib diisi sebelum mengunduh PDF.',
            'design.template.in' => 'Template CV yang dipilih tidak valid.',
            'design.accent_color.regex' => 'Format warna aksen harus berupa kode hex 6 digit (contoh: #1e3a5f).',
            'personal.photo.max' => 'Ukuran foto profil terlalu besar. Gunakan gambar di bawah 2 MB.',
            'personal.photo.regex' => 'Format foto profil tidak didukung. Gunakan PNG, JPG, atau WebP.',
        ];
    }
}
