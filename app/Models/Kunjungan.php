<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kunjungan extends Model
{
    use HasFactory;

    protected $table = 'kunjungans';

    public const STATUS_LIST = [
        'Ditangani',
        'Istirahat di UKS',
        'Pulang',
        'Dirujuk',
    ];

    protected $fillable = [
        'siswa_id',
        'obat_id',
        'user_id',
        'tanggal_kunjungan',
        'keluhan',
        'tindakan',
        'jumlah_obat',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'datetime',
            'jumlah_obat' => 'integer',
        ];
    }

    /**
     * Relasi N : 1 ke Siswa.
     */
    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    /**
     * Relasi N : 1 ke Obat.
     */
    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class);
    }

    /**
     * Petugas yang mencatat kunjungan.
     */
    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
