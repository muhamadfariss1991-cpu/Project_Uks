<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Obat extends Model
{
    use HasFactory;

    protected $table = 'obats';

    public const KATEGORI_LIST = [
        'Analgesik & Antipiretik',
        'Antiseptik',
        'Pencernaan',
        'Pernapasan',
        'Perlengkapan P3K',
        'Vitamin & Suplemen',
        'Minyak & Balsem',
        'Lainnya',
    ];

    public const SATUAN_LIST = [
        'Tablet',
        'Kapsul',
        'Botol',
        'Sachet',
        'Strip',
        'Pcs',
        'Pack',
        'Roll',
        'Tube',
    ];

    protected $fillable = [
        'kode_obat',
        'nama_obat',
        'kategori',
        'stok',
        'satuan',
        'tanggal_kadaluarsa',
        'keterangan',
        'gambar',
    ];

    protected function casts(): array
    {
        return [
            'stok' => 'integer',
            'tanggal_kadaluarsa' => 'date',
        ];
    }

    /**
     * Satu obat dapat diberikan berkali-kali pada kunjungan (1 : N).
     */
    public function kunjungans(): HasMany
    {
        return $this->hasMany(Kunjungan::class);
    }

    /**
     * Status ketersediaan stok obat.
     */
    public function getStatusStokAttribute(): string
    {
        if ($this->stok <= 0) {
            return 'Habis';
        }

        if ($this->stok <= 10) {
            return 'Menipis';
        }

        return 'Tersedia';
    }
}
