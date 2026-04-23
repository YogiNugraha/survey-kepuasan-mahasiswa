<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SurveySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat User Admin
        \App\Models\User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'admin@survey.test',
            'password' => bcrypt('password'), // password
        ]);

        // Buat Fakultas MIPA
        $fmipa = \App\Models\Faculty::create([
            'code' => 'FMIPA',
            'name' => 'Fakultas MIPA'
        ]);

        $fmipa->studyPrograms()->createMany([
            ['code' => 'SI', 'name' => 'Sistem Informasi'],
            ['code' => 'TI', 'name' => 'Teknik Informatika'],
            ['code' => 'MTK', 'name' => 'Matematika'],
        ]);

        // Buat Fakultas Ekonomi
        $feb = \App\Models\Faculty::create([
            'code' => 'FEB',
            'name' => 'Fakultas Ekonomi dan Bisnis'
        ]);

        $feb->studyPrograms()->createMany([
            ['code' => 'MJM', 'name' => 'Manajemen'],
            ['code' => 'AKN', 'name' => 'Akuntansi'],
        ]);
    }
}
