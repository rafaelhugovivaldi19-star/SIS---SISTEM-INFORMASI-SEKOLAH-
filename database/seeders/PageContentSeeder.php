<?php

namespace Database\Seeders;

use App\Models\PageContent;
use Illuminate\Database\Seeder;

class PageContentSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            // ============ UMUM / NAVBAR ============
            'site_title'        => 'SIS — Sistem Informasi Sekolah Terbaik',
            'nav_logo_text'     => 'SIS',
            // logo_image sengaja tidak diisi default di sini,
            // supaya sistem otomatis pakai public/book.png selama belum ada yang diupload.

            // ============ HERO ============
            'hero_eyebrow'      => 'DIPAKAI 500+ SEKOLAH DI INDONESIA',
            'hero_title'        => 'Satu Platform untuk Sekolah yang Bergerak Lebih Cepat',
            'hero_highlight'    => 'Sekolah', // kata yang diwarnai kuning di judul
            'hero_description'  => 'Kelola akademik, absensi, nilai, dan komunikasi orang tua tanpa kertas, tanpa ribet, dan tanpa drama akhir semester.',
            'hero_btn_primary'  => 'Mulai Sekarang →',
            'hero_btn_secondary'=> 'Lihat Demo',
            'hero_stat2_value'  => 'A-',
            'hero_stat2_label'  => 'Rata-rata Nilai',
            'hero_stat3_value'  => '1.2k',
            'hero_stat3_label'  => 'Orang Tua Aktif',

            // ============ FITUR ============
            'features_kicker'   => 'FITUR UNGGULAN',
            'features_heading'  => 'Semua yang Sekolah Butuhkan, Satu Login',
            'feature1_icon'     => '📊',
            'feature1_title'    => 'Sistem Akademik',
            'feature1_desc'     => 'Pantau nilai, kurikulum, dan perkembangan belajar siswa secara real-time dari satu dashboard.',
            'feature2_icon'     => '🖐️',
            'feature2_title'    => 'Absensi Digital',
            'feature2_desc'     => 'Rekam kehadiran otomatis dengan notifikasi langsung ke orang tua saat siswa datang atau izin.',
            'feature3_icon'     => '📱',
            'feature3_title'    => 'Portal Orang Tua',
            'feature3_desc'     => 'Orang tua mengakses perkembangan anak kapan saja, di mana saja, langsung dari ponsel.',

            // ============ KENAPA / WHY ============
            'why_kicker'        => 'KENAPA SIS OK',
            'why_heading'       => 'Dibangun untuk Sekolah yang Serius soal Data',
            'why_item1'         => 'Mudah digunakan oleh guru, staf, dan orang tua tanpa pelatihan panjang',
            'why_item2'         => 'Data terenkripsi dan tersimpan aman di server terpercaya',
            'why_item3'         => 'Fitur lengkap dari akademik sampai komunikasi orang tua',
            'why_item4'         => 'Dukungan tim teknis 24/7 setiap hari kerja maupun libur',
            'why_stat_big'      => '99.9%',
            'why_stat_sub'      => 'Uptime sistem sepanjang tahun ajaran',
            'why_stat2_value'   => '4.8/5',
            'why_stat2_label'   => 'Rating dari admin sekolah',
            'why_stat3_value'   => '24/7',
            'why_stat3_label'   => 'Dukungan teknis siap bantu',

            // ============ TESTIMONI ============
            'testi_kicker'      => 'TESTIMONI PENGGUNA',
            'testi_heading'     => 'Dipercaya Guru dan Kepala Sekolah',

            // ============ CTA BAND ============
            'cta_title'         => 'Siap Membuat Sekolahmu Lebih Terorganisir?',
            'cta_btn_text'      => 'Coba Gratis 14 Hari',

            // ============ FOOTER ============
            'footer_desc'       => 'Sistem Informasi Sekolah, Jl. Pendidikan No. 12, Indonesia. Menjadi partner digital sekolah modern di seluruh Indonesia.',
            'contact_phone'     => '+62 812 3456 7890',
            'contact_email'     => 'halo@sisok.id',
            'contact_hours'     => 'Senin–Jumat, 08.00–17.00',
            'footer_copyright'  => '© 2026 SIS OK. Menuju pendidikan unggul melalui teknologi digital.',
        ];

        foreach ($defaults as $key => $value) {
            PageContent::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}