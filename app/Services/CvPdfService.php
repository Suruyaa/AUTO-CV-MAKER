<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class CvPdfService
{
    /**
     * Pemetaan pilihan font ke font yang didukung penuh oleh DomPDF.
     *
     * @var array<string, string>
     */
    private const FONT_MAP = [
        'sans' => 'DejaVu Sans',
        'serif' => 'DejaVu Serif',
        'clean' => 'Helvetica',
    ];

    /**
     * Render dan kembalikan response download PDF A4.
     *
     * @param  array<string, mixed>  $payload
     */
    public function download(array $payload): Response
    {
        $cv = $this->normalize($payload);
        $template = $cv['design']['template'];
        $defaultFont = self::FONT_MAP[$cv['design']['font']] ?? 'DejaVu Sans';

        $pdf = Pdf::setOption([
            'dpi' => 150,
            'defaultFont' => $defaultFont,
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => false,
        ])
            ->loadView("pdf.templates.{$template}", [
                'cv' => $cv,
                'fontFamily' => $defaultFont,
            ])
            ->setPaper('a4', 'portrait');

        $nameSlug = Str::slug($cv['personal']['full_name'] ?: 'tanpa-nama');
        $filename = 'CV-'.($nameSlug !== '' ? $nameSlug : 'otomatis').'.pdf';

        return $pdf->download($filename);
    }

    /**
     * Normalisasi data agar template PDF bersih dan bebas section kosong.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function normalize(array $payload): array
    {
        $design = $payload['design'] ?? [];
        $personal = $payload['personal'] ?? [];

        $experiences = collect($payload['experiences'] ?? [])
            ->map(function (array $item): array {
                $lines = $this->splitLines($item['description'] ?? '');

                return [
                    'position' => trim((string) ($item['position'] ?? '')),
                    'company' => trim((string) ($item['company'] ?? '')),
                    'location' => trim((string) ($item['location'] ?? '')),
                    'period' => trim((string) ($item['period'] ?? '')),
                    'bullets' => $lines,
                ];
            })
            ->filter(fn (array $item): bool => $item['position'] !== '' || $item['company'] !== '' || count($item['bullets']) > 0)
            ->values()
            ->all();

        $educations = collect($payload['educations'] ?? [])
            ->map(fn (array $item): array => [
                'degree' => trim((string) ($item['degree'] ?? '')),
                'institution' => trim((string) ($item['institution'] ?? '')),
                'period' => trim((string) ($item['period'] ?? '')),
                'gpa' => trim((string) ($item['gpa'] ?? '')),
                'notes' => trim((string) ($item['notes'] ?? '')),
            ])
            ->filter(fn (array $item): bool => $item['degree'] !== '' || $item['institution'] !== '')
            ->values()
            ->all();

        $skills = collect($payload['skills'] ?? [])
            ->map(fn (array $item): array => [
                'name' => trim((string) ($item['name'] ?? '')),
                'level' => trim((string) ($item['level'] ?? '')),
            ])
            ->filter(fn (array $item): bool => $item['name'] !== '')
            ->values()
            ->all();

        $projects = collect($payload['projects'] ?? [])
            ->map(fn (array $item): array => [
                'name' => trim((string) ($item['name'] ?? '')),
                'role' => trim((string) ($item['role'] ?? '')),
                'period' => trim((string) ($item['period'] ?? '')),
                'link' => trim((string) ($item['link'] ?? '')),
                'description' => trim((string) ($item['description'] ?? '')),
            ])
            ->filter(fn (array $item): bool => $item['name'] !== '' || $item['description'] !== '')
            ->values()
            ->all();

        $certifications = collect($payload['certifications'] ?? [])
            ->map(fn (array $item): array => [
                'name' => trim((string) ($item['name'] ?? '')),
                'issuer' => trim((string) ($item['issuer'] ?? '')),
                'year' => trim((string) ($item['year'] ?? '')),
            ])
            ->filter(fn (array $item): bool => $item['name'] !== '')
            ->values()
            ->all();

        $languages = collect($payload['languages'] ?? [])
            ->map(fn (array $item): array => [
                'name' => trim((string) ($item['name'] ?? '')),
                'level' => trim((string) ($item['level'] ?? '')),
            ])
            ->filter(fn (array $item): bool => $item['name'] !== '')
            ->values()
            ->all();

        return [
            'design' => [
                'template' => (string) ($design['template'] ?? 'ats-classic'),
                'accent_color' => (string) ($design['accent_color'] ?? '#1e3a5f'),
                'font' => (string) ($design['font'] ?? 'sans'),
            ],
            'personal' => [
                'full_name' => trim((string) ($personal['full_name'] ?? '')),
                'headline' => trim((string) ($personal['headline'] ?? '')),
                'email' => trim((string) ($personal['email'] ?? '')),
                'phone' => trim((string) ($personal['phone'] ?? '')),
                'location' => trim((string) ($personal['location'] ?? '')),
                'linkedin' => trim((string) ($personal['linkedin'] ?? '')),
                'website' => trim((string) ($personal['website'] ?? '')),
                'summary' => trim((string) ($personal['summary'] ?? '')),
                'photo' => $this->sanitizePhoto((string) ($personal['photo'] ?? '')),
            ],
            'experiences' => $experiences,
            'educations' => $educations,
            'skills' => $skills,
            'projects' => $projects,
            'certifications' => $certifications,
            'languages' => $languages,
        ];
    }

    /**
     * Pecah deskripsi multi-baris menjadi daftar bullet bersih.
     *
     * @return array<int, string>
     */
    private function splitLines(string $text): array
    {
        $lines = preg_split('/\r\n|\r|\n/', trim($text)) ?: [];

        return collect($lines)
            ->map(fn (string $line): string => ltrim(trim($line), "•-* \t"))
            ->filter(fn (string $line): bool => $line !== '')
            ->values()
            ->all();
    }

    /**
     * Pastikan hanya data URI gambar yang valid diteruskan ke DomPDF.
     */
    private function sanitizePhoto(string $photo): string
    {
        $photo = trim($photo);
        if ($photo === '') {
            return '';
        }

        if (preg_match('/^data:image\/(png|jpe?g|webp);base64,[A-Za-z0-9+\/=]+$/', $photo) === 1) {
            return $photo;
        }

        return '';
    }
}
