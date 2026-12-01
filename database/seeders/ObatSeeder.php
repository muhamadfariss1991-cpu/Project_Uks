<?php

namespace Database\Seeders;

use App\Models\Obat;
use Illuminate\Database\Seeder;

class ObatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $obats = [
            [
                'kode_obat' => 'OBT-001',
                'nama_obat' => 'Paracetamol 500mg',
                'kategori' => 'Analgesik & Antipiretik',
                'stok' => 45,
                'satuan' => 'Tablet',
                'tanggal_kadaluarsa' => now()->addMonths(14)->toDateString(),
                'keterangan' => 'Meredakan demam dan sakit kepala. Dosis: 1 tablet setelah makan.',
            ],
            [
                'kode_obat' => 'OBT-002',
                'nama_obat' => 'Antasida Doen',
                'kategori' => 'Pencernaan',
                'stok' => 30,
                'satuan' => 'Tablet',
                'tanggal_kadaluarsa' => now()->addMonths(10)->toDateString(),
                'keterangan' => 'Mengatasi sakit maag, nyeri ulu hati, dan asam lambung berlebih.',
            ],
            [
                'kode_obat' => 'OBT-003',
                'nama_obat' => 'Povidone Iodine (Betadine) 30ml',
                'kategori' => 'Antiseptik',
                'stok' => 12,
                'satuan' => 'Botol',
                'tanggal_kadaluarsa' => now()->addMonths(18)->toDateString(),
                'keterangan' => 'Antiseptik luar untuk membersihkan luka lecet atau luka ringan.',
            ],
            [
                'kode_obat' => 'OBT-004',
                'nama_obat' => 'Plester Luka (Hansaplast)',
                'kategori' => 'Perlengkapan P3K',
                'stok' => 60,
                'satuan' => 'Pcs',
                'tanggal_kadaluarsa' => now()->addMonths(24)->toDateString(),
                'keterangan' => 'Penutup luka ringan agar tetap higienis dan terlindung.',
            ],
            [
                'kode_obat' => 'OBT-005',
                'nama_obat' => 'Minyak Kayu Putih 60ml',
                'kategori' => 'Minyak & Balsem',
                'stok' => 8,
                'satuan' => 'Botol',
                'tanggal_kadaluarsa' => now()->addMonths(12)->toDateString(),
                'keterangan' => 'Untuk meredakan pusing, mual, masuk angin, dan perut kembung.',
            ],
            [
                'kode_obat' => 'OBT-006',
                'nama_obat' => 'Oralit 200ml',
                'kategori' => 'Pencernaan',
                'stok' => 25,
                'satuan' => 'Sachet',
                'tanggal_kadaluarsa' => now()->addMonths(8)->toDateString(),
                'keterangan' => 'Menggantikan cairan tubuh akibat diare atau dehidrasi ringan.',
            ],
            [
                'kode_obat' => 'OBT-007',
                'nama_obat' => 'Vitamin C 500mg',
                'kategori' => 'Vitamin & Suplemen',
                'stok' => 50,
                'satuan' => 'Tablet',
                'tanggal_kadaluarsa' => now()->addMonths(16)->toDateString(),
                'keterangan' => 'Membantu menjaga daya tahan tubuh dan pemulihan kondisi siswa.',
            ],
            [
                'kode_obat' => 'OBT-008',
                'nama_obat' => 'Kasa Steril 16x16cm',
                'kategori' => 'Perlengkapan P3K',
                'stok' => 6,
                'satuan' => 'Pack',
                'tanggal_kadaluarsa' => now()->addMonths(20)->toDateString(),
                'keterangan' => 'Kain kasa steril untuk membalut luka terbuka sebelum penanganan lanjut.',
            ],
        ];

        foreach ($obats as $obat) {
            Obat::updateOrCreate(['kode_obat' => $obat['kode_obat']], $obat);
        }
    }
}
