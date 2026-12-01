<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $siswas = [
            [
                'nis' => '2025001',
                'nama' => 'Ahmad Fauzi',
                'kelas' => 'X PPLG 1',
                'jenis_kelamin' => 'L',
                'no_telp' => '081250010001',
                'alamat' => 'Jl. Pangeran Hidayatullah No. 12, Banjarbaru',
                'riwayat_alergi' => null,
            ],
            [
                'nis' => '2025002',
                'nama' => 'Siti Aisyah Putri',
                'kelas' => 'X PPLG 1',
                'jenis_kelamin' => 'P',
                'no_telp' => '081250010002',
                'alamat' => 'Jl. A. Yani Km. 34, Banjarbaru',
                'riwayat_alergi' => 'Alergi debu',
            ],
            [
                'nis' => '2025003',
                'nama' => 'Muhammad Rizky Pratama',
                'kelas' => 'X PPLG 2',
                'jenis_kelamin' => 'L',
                'no_telp' => '081250010003',
                'alamat' => 'Komplek Griya Permata Blok B, Banjarbaru',
                'riwayat_alergi' => null,
            ],
            [
                'nis' => '2025004',
                'nama' => 'Nadia Khairunnisa',
                'kelas' => 'XI PPLG 1',
                'jenis_kelamin' => 'P',
                'no_telp' => '081250010004',
                'alamat' => 'Jl. Karang Anyar 1, Loktabat Utara',
                'riwayat_alergi' => 'Alergi antibiotik amoxicillin',
            ],
            [
                'nis' => '2025005',
                'nama' => 'Dimas Aditya Saputra',
                'kelas' => 'XI TKJ 1',
                'jenis_kelamin' => 'L',
                'no_telp' => '081250010005',
                'alamat' => 'Jl. Kemuning No. 45, Banjarbaru Selatan',
                'riwayat_alergi' => null,
            ],
            [
                'nis' => '2025006',
                'nama' => 'Aulia Rahmawati',
                'kelas' => 'XI PPLG 2',
                'jenis_kelamin' => 'P',
                'no_telp' => '081250010006',
                'alamat' => 'Jl. RO Ulin No. 88, Landasan Ulin',
                'riwayat_alergi' => 'Asma ringan',
            ],
            [
                'nis' => '2025007',
                'nama' => 'Bagas Setiawan',
                'kelas' => 'XII PPLG 1',
                'jenis_kelamin' => 'L',
                'no_telp' => '081250010007',
                'alamat' => 'Jl. Trikora No. 19, Banjarbaru',
                'riwayat_alergi' => null,
            ],
            [
                'nis' => '2025008',
                'nama' => 'Zahra Salsabila',
                'kelas' => 'XII TKJ 1',
                'jenis_kelamin' => 'P',
                'no_telp' => '081250010008',
                'alamat' => 'Jl. Panglima Batur Barat No. 7, Banjarbaru',
                'riwayat_alergi' => 'Alergi seafood',
            ],
            [
                'nis' => '2025009',
                'nama' => 'Farhan Maulana',
                'kelas' => 'X TKJ 1',
                'jenis_kelamin' => 'L',
                'no_telp' => '081250010009',
                'alamat' => 'Jl. Mistar Cokrokusumo No. 23, Cempaka',
                'riwayat_alergi' => null,
            ],
            [
                'nis' => '2025010',
                'nama' => 'Intan Permata Sari',
                'kelas' => 'XII PPLG 1',
                'jenis_kelamin' => 'P',
                'no_telp' => '081250010010',
                'alamat' => 'Jl. Bhayangkara No. 5, Banjarbaru',
                'riwayat_alergi' => null,
            ],
            [
                'nis' => '2025011',
                'nama' => 'Ihsan Fakot',
                'kelas' => 'Belum ditentukan',
                'jenis_kelamin' => 'L',
                'no_telp' => null,
                'alamat' => null,
                'riwayat_alergi' => null,
            ],
        ];

        foreach ($siswas as $siswa) {
            Siswa::updateOrCreate(['nis' => $siswa['nis']], $siswa);
        }
    }
}
