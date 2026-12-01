<?php

namespace Database\Seeders;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

class KunjunganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Kunjungan::count() > 0) {
            return;
        }

        $siswas = Siswa::all()->keyBy('nis');
        $obats = Obat::all()->keyBy('kode_obat');

        $records = [
            [
                'nis' => '2025001',
                'kode_obat' => 'OBT-001',
                'days_ago' => 6,
                'hour' => 9,
                'keluhan' => 'Pusing dan demam ringan sejak jam pelajaran pertama',
                'tindakan' => 'Cek suhu tubuh (37.8°C), istirahat 30 menit, diberi Paracetamol',
                'jumlah_obat' => 1,
                'status' => 'Istirahat di UKS',
                'catatan' => 'Suhu menurun setelah istirahat.',
            ],
            [
                'nis' => '2025002',
                'kode_obat' => 'OBT-002',
                'days_ago' => 5,
                'hour' => 10,
                'keluhan' => 'Nyeri ulu hati dan mual karena belum sarapan',
                'tindakan' => 'Diberi Antasida dan teh hangat',
                'jumlah_obat' => 1,
                'status' => 'Ditangani',
                'catatan' => 'Dianjurkan makan siang tepat waktu.',
            ],
            [
                'nis' => '2025003',
                'kode_obat' => 'OBT-003',
                'days_ago' => 4,
                'hour' => 8,
                'keluhan' => 'Luka lecet di lutut kanan akibat terjatuh saat pelajaran olahraga',
                'tindakan' => 'Pembersihan luka dengan NaCl dan oles Povidone Iodine',
                'jumlah_obat' => 1,
                'status' => 'Ditangani',
                'catatan' => 'Luka sudah ditutup kasa bersih.',
            ],
            [
                'nis' => '2025004',
                'kode_obat' => 'OBT-005',
                'days_ago' => 3,
                'hour' => 11,
                'keluhan' => 'Mual, pusing, dan badan terasa dingin',
                'tindakan' => 'Oles minyak kayu putih dan istirahat di bed UKS',
                'jumlah_obat' => 1,
                'status' => 'Istirahat di UKS',
                'catatan' => 'Kembali ke kelas setelah 45 menit.',
            ],
            [
                'nis' => '2025005',
                'kode_obat' => 'OBT-004',
                'days_ago' => 2,
                'hour' => 13,
                'keluhan' => 'Jari telunjuk tergores cutter saat praktik',
                'tindakan' => 'Bersihkan luka dan tempel plester luka',
                'jumlah_obat' => 2,
                'status' => 'Ditangani',
                'catatan' => 'Luka tidak dalam.',
            ],
            [
                'nis' => '2025001',
                'kode_obat' => 'OBT-007',
                'days_ago' => 2,
                'hour' => 9,
                'keluhan' => 'Badan terasa lemas setelah upacara bendera',
                'tindakan' => 'Berikan air minum dan Vitamin C',
                'jumlah_obat' => 1,
                'status' => 'Ditangani',
                'catatan' => 'Kondisi membaik dengan cepat.',
            ],
            [
                'nis' => '2025006',
                'kode_obat' => 'OBT-005',
                'days_ago' => 1,
                'hour' => 10,
                'keluhan' => 'Sesak ringan dan pusing setelah lari pemanasan',
                'tindakan' => 'Duduk tenang, atur napas, oles minyak kayu putih, hubungi wali kelas',
                'jumlah_obat' => 1,
                'status' => 'Pulang',
                'catatan' => 'Dijemput orang tua untuk istirahat di rumah.',
            ],
            [
                'nis' => '2025007',
                'kode_obat' => 'OBT-001',
                'days_ago' => 1,
                'hour' => 12,
                'keluhan' => 'Sakit kepala sebelah dan demam 38.2°C',
                'tindakan' => 'Kompres hangat dan pemberian Paracetamol',
                'jumlah_obat' => 1,
                'status' => 'Istirahat di UKS',
                'catatan' => 'Pantau suhu berkala setiap 30 menit.',
            ],
            [
                'nis' => '2025008',
                'kode_obat' => 'OBT-006',
                'days_ago' => 0,
                'hour' => 8,
                'keluhan' => 'Sakit perut dan lemas karena diare sejak pagi',
                'tindakan' => 'Diberikan larutan Oralit 1 sachet dan istirahat',
                'jumlah_obat' => 1,
                'status' => 'Dirujuk',
                'catatan' => 'Dirujuk ke Puskesmas terdekat didampingi guru piket.',
            ],
            [
                'nis' => '2025009',
                'kode_obat' => 'OBT-004',
                'days_ago' => 0,
                'hour' => 9,
                'keluhan' => 'Lecet pada telapak tangan kanan saat praktikum jaringan',
                'tindakan' => 'Dibersihkan dan dipasang plester luka',
                'jumlah_obat' => 1,
                'status' => 'Ditangani',
                'catatan' => 'Dapat melanjutkan pelajaran.',
            ],
        ];

        foreach ($records as $item) {
            $siswa = $siswas->get($item['nis']);
            $obat = $obats->get($item['kode_obat']);

            if (! $siswa || ! $obat) {
                continue;
            }

            Kunjungan::create([
                'siswa_id' => $siswa->id,
                'obat_id' => $obat->id,
                'user_id' => null,
                'tanggal_kunjungan' => now()->subDays($item['days_ago'])->setTime($item['hour'], 15),
                'keluhan' => $item['keluhan'],
                'tindakan' => $item['tindakan'],
                'jumlah_obat' => $item['jumlah_obat'],
                'status' => $item['status'],
                'catatan' => $item['catatan'],
            ]);
        }
    }
}
