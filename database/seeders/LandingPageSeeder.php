<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
// Ini 2 baris tambahan yang penting:
use App\Models\Attendance;
use App\Models\Testimonial;

class LandingPageSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Mengisi Data Absensi untuk Ticker Berjalan
        Attendance::create([
            'student_name' => 'Ahmad R.',
            'class' => '9A',
            'status' => 'hadir'
        ]);

        Attendance::create([
            'student_name' => 'Siti K.',
            'class' => '7C',
            'status' => 'sakit'
        ]);

        Attendance::create([
            'student_name' => 'Budi Utomo',
            'class' => '8B',
            'status' => 'hadir'
        ]);

        // 2. Mengisi Data Testimoni
        Testimonial::create([
            'name' => 'Pak Dedi Kurniawan',
            'role' => 'Kepala Sekolah, SMA 3',
            'message' => 'Laporan yang dulu butuh berhari-hari sekarang selesai dalam hitungan menit.',
            'stars' => 5
        ]);

        Testimonial::create([
            'name' => 'Bu Rina Wulandari',
            'role' => 'Wali Kelas, SMP 1',
            'message' => 'Orang tua jadi lebih terlibat karena notifikasi absensi langsung sampai ke ponsel mereka.',
            'stars' => 5
        ]);

        Testimonial::create([
            'name' => 'Pak Fajar Aditya',
            'role' => 'Admin Tata Usaha',
            'message' => 'Support timnya cepat tanggap, migrasi data dari sistem lama pun berjalan mulus.',
            'stars' => 5
        ]);
    }
}