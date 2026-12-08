<?php

namespace App\Services;

class CvSampleDataService
{
    /**
     * Metadata template, warna aksen, dan pilihan font.
     *
     * @return array<string, mixed>
     */
    public function meta(): array
    {
        return [
            'templates' => [
                [
                    'id' => 'ats-classic',
                    'name' => 'ATS Classic',
                    'tag' => 'Ramah HRD / ATS',
                    'description' => 'Satu kolom bersih dengan hierarki tegas dan mudah dibaca sistem ATS.',
                ],
                [
                    'id' => 'modern-two-column',
                    'name' => 'Modern Two-Column',
                    'tag' => 'Populer',
                    'description' => 'Sidebar aksen untuk kontak & keahlian, kolom utama lega untuk pengalaman.',
                ],
                [
                    'id' => 'minimalist-executive',
                    'name' => 'Minimalist Executive',
                    'tag' => 'Elegan',
                    'description' => 'Tipografi rapi dengan aksen garis halus untuk tampilan profesional premium.',
                ],
            ],
            'colors' => [
                ['name' => 'Navy', 'hex' => '#1e3a5f'],
                ['name' => 'Slate', 'hex' => '#0f172a'],
                ['name' => 'Emerald', 'hex' => '#047857'],
                ['name' => 'Royal Blue', 'hex' => '#1d4ed8'],
                ['name' => 'Burgundy', 'hex' => '#881337'],
                ['name' => 'Amber', 'hex' => '#b45309'],
            ],
            'fonts' => [
                ['id' => 'sans', 'name' => 'Modern Sans', 'preview' => 'Inter / Helvetica'],
                ['id' => 'serif', 'name' => 'Classic Serif', 'preview' => 'Georgia / Times'],
                ['id' => 'clean', 'name' => 'Clean Geometric', 'preview' => 'Plus Jakarta / DejaVu'],
            ],
        ];
    }

    /**
     * Data contoh siap pakai untuk tombol "Isi Contoh Data".
     *
     * @return array<string, mixed>
     */
    public function sample(): array
    {
        return [
            'design' => [
                'template' => 'modern-two-column',
                'accent_color' => '#1e3a5f',
                'font' => 'sans',
            ],
            'personal' => [
                'full_name' => 'Nadia Pratama Putra',
                'headline' => 'Full-Stack Web Developer (Laravel & Vue)',
                'email' => 'nadia.pratama@email.com',
                'phone' => '+62 812-3456-7890',
                'location' => 'Yogyakarta, Indonesia',
                'linkedin' => 'linkedin.com/in/nadiapratama',
                'website' => 'nadiapratama.dev',
                'summary' => 'Software Engineer berpengalaman 4+ tahun dalam merancang dan mengembangkan aplikasi web skala produksi menggunakan Laravel, REST API, dan JavaScript modern. Terbiasa mengoptimasi performa database, membangun antarmuka responsif, serta berkolaborasi lintas tim produk dan desain.',
                'photo' => '',
            ],
            'experiences' => [
                [
                    'position' => 'Senior Laravel Developer',
                    'company' => 'PT Nusantara Digital Solusi',
                    'location' => 'Jakarta (Remote)',
                    'period' => 'Jan 2024 – Sekarang',
                    'description' => "Memimpin pengembangan portal manajemen akademik yang melayani 15.000+ pengguna aktif bulanan.\nMengoptimalkan query Eloquent dan caching Redis sehingga waktu respon API turun 48%.\nMenerapkan automated testing (PHPUnit) dan CI/CD pipeline untuk mengurangi bug rilis produksi.",
                ],
                [
                    'position' => 'Web Developer',
                    'company' => 'CV Karya Inovasi Teknologi',
                    'location' => 'Yogyakarta',
                    'period' => 'Jul 2021 – Des 2023',
                    'description' => "Membangun 8+ aplikasi sistem informasi, e-commerce, dan dashboard analitik menggunakan Laravel & Tailwind CSS.\nMengintegrasikan payment gateway Midtrans serta layanan notifikasi email & WhatsApp otomatis.\nMembimbing 3 developer junior melalui code review mingguan dan dokumentasi teknis.",
                ],
            ],
            'educations' => [
                [
                    'degree' => 'S1 Teknik Informatika',
                    'institution' => 'Universitas Yogyakarta Merdeka',
                    'period' => '2017 – 2021',
                    'gpa' => 'IPK 3.84 / 4.00',
                    'notes' => 'Asisten Praktikum Pemrograman Web & Basis Data (2019–2021).',
                ],
            ],
            'skills' => [
                ['name' => 'Laravel & PHP 8', 'level' => 'Mahir'],
                ['name' => 'MySQL / PostgreSQL', 'level' => 'Mahir'],
                ['name' => 'Tailwind CSS & Alpine.js', 'level' => 'Mahir'],
                ['name' => 'REST API & Git', 'level' => 'Mahir'],
                ['name' => 'Docker & Linux Server', 'level' => 'Menengah'],
                ['name' => 'UI/UX Prototyping', 'level' => 'Menengah'],
            ],
            'projects' => [
                [
                    'name' => 'Sistem Informasi Magang & Karier Kampus',
                    'role' => 'Lead Developer',
                    'period' => '2024',
                    'link' => 'github.com/nadiapratama/career-portal',
                    'description' => 'Platform matching lowongan magang mahasiswa dengan fitur tracking lamaran dan generate surat pengantar otomatis.',
                ],
                [
                    'name' => 'Aplikasi Kasir & Inventori Multi-Cabang',
                    'role' => 'Full-Stack Developer',
                    'period' => '2023',
                    'link' => 'pos-demo.nadiapratama.dev',
                    'description' => 'Dashboard POS real-time dengan laporan laba-rugi harian, ekspor PDF/Excel, dan manajemen stok otomatis.',
                ],
            ],
            'certifications' => [
                [
                    'name' => 'AWS Certified Cloud Practitioner',
                    'issuer' => 'Amazon Web Services',
                    'year' => '2024',
                ],
                [
                    'name' => 'Junior Web Developer (BNSP)',
                    'issuer' => 'LSP Teknologi Digital',
                    'year' => '2022',
                ],
            ],
            'languages' => [
                ['name' => 'Bahasa Indonesia', 'level' => 'Aktif (Native)'],
                ['name' => 'Bahasa Inggris', 'level' => 'Profesional (TOEFL 560)'],
            ],
        ];
    }
}
