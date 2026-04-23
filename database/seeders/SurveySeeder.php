<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\Hash;

class SurveySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        // Admin
        \App\Models\User::create([
            'name' => 'Super Admin',
            'email' => 'admin@survey.test',
            'password' => Hash::make('password'),
        ]);

        // Fakultas FIPK
        $fipk = \App\Models\Faculty::create([
            'code' => 'FIPK',
            'short_name' => 'FIPK',
            'name' => 'Fakultas Ilmu Pendidikan dan Keguruan'
        ]);

        $fipk->studyPrograms()->createMany([
            ['code' => 'PGSD01', 'short_name' => 'PGSD', 'name' => 'Pendidikan Guru Sekolah Dasar'],
            ['code' => 'PGPAUD01', 'short_name' => 'PGPAUD', 'name' => 'Pendidikan Guru PAUD'],
        ]);

        // Fakultas FEB
        $feb = \App\Models\Faculty::create([
            'code' => 'FEB',
            'short_name' => 'FEB',
            'name' => 'Fakultas Ekonomi dan Bisnis'
        ]);

        $feb->studyPrograms()->createMany([
            ['code' => 'MJM01', 'short_name' => 'MJM', 'name' => 'Manajemen'],
            ['code' => 'AKN01', 'short_name' => 'AKN', 'name' => 'Akuntansi'],
        ]);
    }
}
