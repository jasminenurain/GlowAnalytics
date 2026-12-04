<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Respondent;

class RespondentSeeder extends Seeder
{
    public function run(): void
    {
        $respondents = [
            [
                'name' => 'Alya Putri',
                'age' => 22,
                'gender' => 'Perempuan',
                'skin_type' => 'Berminyak',
                'occupation' => 'Mahasiswa',
            ],
            [
                'name' => 'Nadia Safitri',
                'age' => 25,
                'gender' => 'Perempuan',
                'skin_type' => 'Kering',
                'occupation' => 'Karyawan',
            ],
            [
                'name' => 'Dinda Maharani',
                'age' => 21,
                'gender' => 'Perempuan',
                'skin_type' => 'Kombinasi',
                'occupation' => 'Mahasiswa',
            ],
            [
                'name' => 'Siti Rahma',
                'age' => 28,
                'gender' => 'Perempuan',
                'skin_type' => 'Sensitif',
                'occupation' => 'Wirausaha',
            ],
            [
                'name' => 'Citra Amelia',
                'age' => 24,
                'gender' => 'Perempuan',
                'skin_type' => 'Normal',
                'occupation' => 'Karyawan',
            ],
            [
                'name' => 'Rani Oktavia',
                'age' => 23,
                'gender' => 'Perempuan',
                'skin_type' => 'Berminyak',
                'occupation' => 'Mahasiswa',
            ],
            [
                'name' => 'Maya Anggraini',
                'age' => 27,
                'gender' => 'Perempuan',
                'skin_type' => 'Kering',
                'occupation' => 'Karyawan',
            ],
            [
                'name' => 'Intan Permata',
                'age' => 26,
                'gender' => 'Perempuan',
                'skin_type' => 'Kombinasi',
                'occupation' => 'Guru',
            ],
            [
                'name' => 'Bella Ananda',
                'age' => 20,
                'gender' => 'Perempuan',
                'skin_type' => 'Sensitif',
                'occupation' => 'Mahasiswa',
            ],
            [
                'name' => 'Putri Lestari',
                'age' => 29,
                'gender' => 'Perempuan',
                'skin_type' => 'Normal',
                'occupation' => 'Karyawan',
            ],
        ];

        foreach ($respondents as $respondent) {
            Respondent::updateOrCreate(
                ['name' => $respondent['name']],
                $respondent
            );
        }
    }
}