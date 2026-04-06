<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kelas 1: Coding
        Program::create([
            'title' => 'STEM & Coding Dasar',
            'age_group' => 'USIA 5-8 TAHUN',
            'description' => 'Pengenalan konsep sains melalui eksperimen dan game.',
            'price' => 'Rp 250.000 / bulan',
            'day' => 'Sabtu',
            'time_start' => '08:00',
            'time_end' => '10:00',
            'teacher' => 'Kak Budi',
            'color_theme' => 'emerald',
            'is_active' => true,
        ]);

        // Kelas 2: Robotik
        Program::create([
            'title' => 'Robotika WeDo 2.0',
            'age_group' => 'USIA 8-12 TAHUN',
            'description' => 'Belajar logika algoritma dan konstruksi robot LEGO.',
            'price' => 'Rp 350.000 / bulan',
            'day' => 'Minggu',
            'time_start' => '13:00',
            'time_end' => '15:00',
            'teacher' => 'Kak Siti',
            'color_theme' => 'sky',
            'is_active' => true,
        ]);

        // Kelas 3: Desain
        Program::create([
            'title' => 'Digital Design',
            'age_group' => 'KREATIF',
            'description' => 'Membuat karakter dan animasi digital.',
            'price' => 'Rp 300.000 / bulan',
            'day' => 'Minggu',
            'time_start' => '15:30',
            'time_end' => '17:30',
            'teacher' => 'Kak Andi',
            'color_theme' => 'violet',
            'is_active' => true,
        ]);
    }
}
