<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    /**
     * Contoh 5 program (satu per pilar) supaya beranda dan dashboard tidak kosong.
     * Aman dijalankan berulang: program dicocokkan lewat judul, jadi tidak dobel.
     * Angka "Terkumpul" tidak diisi di sini, karena dihitung otomatis dari donasi terverifikasi.
     */
    public function run(): void
    {
        $programs = [
            [
                'pilar_code'  => 'kemanusiaan',
                'title'       => 'NU Peduli Kemanusiaan',
                'description' => 'Bantuan kebutuhan dasar, kebencanaan, dan santunan darurat.',
                'indicator'   => 'Kebutuhan mendesak tertangani',
            ],
            [
                'pilar_code'  => 'cerdas',
                'title'       => 'NU Cerdas',
                'description' => 'Beasiswa santri/pelajar yatim dan dhuafa serta dukungan pendidikan.',
                'indicator'   => 'Keberlanjutan pendidikan',
            ],
            [
                'pilar_code'  => 'sehat',
                'title'       => 'NU Sehat',
                'description' => 'Bantuan kesehatan dan rujukan layanan medis.',
                'indicator'   => 'Akses layanan kesehatan meningkat',
            ],
            [
                'pilar_code'  => 'berdaya',
                'title'       => 'NU Berdaya',
                'description' => 'Peralatan usaha, pelatihan keterampilan, dan pendampingan UMKM.',
                'indicator'   => 'Usaha berjalan & pendapatan meningkat',
            ],
            [
                'pilar_code'  => 'hijau',
                'title'       => 'NU Hijau / Pangan',
                'description' => 'Ketahanan pangan, penyediaan air bersih, dan pertanian produktif.',
                'indicator'   => 'Akses pangan/air & produktivitas meningkat',
            ],
        ];

        foreach ($programs as $data) {
            Program::updateOrCreate(
                ['title' => $data['title']],
                $data + [
                    'target_amount'    => 50000000,
                    'collected_amount' => 0,
                    'is_active'        => true,
                ]
            );
        }
    }
}