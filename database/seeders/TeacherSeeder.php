<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Teacher;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        Teacher::create([
            'nip' => '198501012010011002',
            'name' => 'Budi Santoso, S.Pd.',
            'subject' => 'Matematika',
            'phone' => '081234567890',
            'address' => 'Jl. Merdeka No. 10, Kota Besar'
        ]);

        Teacher::create([
            'nip' => '199002022015022003',
            'name' => 'Dewi Lestari, M.Pd.',
            'subject' => 'Bahasa Inggris',
            'phone' => '082345678901',
            'address' => 'Jl. Melati No. 5, Kota Indah'
        ]);
    }
}