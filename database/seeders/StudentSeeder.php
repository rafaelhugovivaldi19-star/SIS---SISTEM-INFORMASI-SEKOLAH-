<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        // Data contoh siswa untuk dicoba
        Student::create([
            'nisn' => '0051234567',
            'name' => 'Andi Wijaya',
            'class_name' => 'X-RPL 1',
            'phone' => '081234567890',
            'address' => 'Jl. Merdeka No. 10, Jakarta'
        ]);

        Student::create([
            'nisn' => '0057654321',
            'name' => 'Siti Rahmawati',
            'class_name' => 'XI-MIPA 2',
            'phone' => '089876543210',
            'address' => 'Jl. Mawar No. 45, Bandung'
        ]);

        Student::create([
            'nisn' => '0061122334',
            'name' => 'Budi Santoso',
            'class_name' => 'XII-IPS 1',
            'phone' => '085678901234',
            'address' => 'Jl. Sudirman No. 12, Surabaya'
        ]);
    }
}