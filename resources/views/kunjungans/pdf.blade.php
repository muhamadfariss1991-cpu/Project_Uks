<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Kunjungan UKS</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1e293b;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #1d4ed8;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .header h1 {
            margin: 0;
            font-size: 16px;
            color: #1d4ed8;
            text-transform: uppercase;
        }
        .header p {
            margin: 4px 0 0;
            font-size: 10px;
            color: #475569;
        }
        .meta {
            margin-bottom: 10px;
            font-size: 10px;
            color: #475569;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #1d4ed8;
            color: #ffffff;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }
        tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .footer {
            margin-top: 16px;
            text-align: right;
            font-size: 10px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Riwayat Kunjungan &amp; Pemberian Obat UKS</h1>
        <p>Sistem Informasi Unit Kesehatan Sekolah (UKS)</p>
    </div>

    <div class="meta">
        <strong>Dicetak:</strong> {{ now()->format('d/m/Y H:i') }} WITA &nbsp;|&nbsp;
        <strong>Total Data:</strong> {{ $kunjungans->count() }} kunjungan
        @if (!empty($filters['tanggal_dari']) || !empty($filters['tanggal_sampai']))
            &nbsp;|&nbsp; <strong>Periode:</strong> {{ $filters['tanggal_dari'] ?: '...' }} s/d {{ $filters['tanggal_sampai'] ?: '...' }}
        @endif
        @if (!empty($filters['status']))
            &nbsp;|&nbsp; <strong>Status:</strong> {{ $filters['status'] }}
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 13%;">Tanggal &amp; Jam</th>
                <th style="width: 9%;">NIS</th>
                <th style="width: 15%;">Nama Siswa</th>
                <th style="width: 10%;">Kelas</th>
                <th style="width: 22%;">Keluhan</th>
                <th style="width: 15%;">Obat &amp; Jumlah</th>
                <th style="width: 12%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kunjungans as $index => $k)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $k->tanggal_kunjungan->format('d/m/Y H:i') }}</td>
                    <td>{{ $k->siswa?->nis ?? '-' }}</td>
                    <td>{{ $k->siswa?->nama ?? '-' }}</td>
                    <td>{{ $k->siswa?->kelas ?? '-' }}</td>
                    <td>{{ $k->keluhan }}</td>
                    <td>{{ $k->obat?->nama_obat ?? '-' }} ({{ $k->jumlah_obat }} {{ $k->obat?->satuan }})</td>
                    <td>{{ $k->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 18px;">Tidak ada data kunjungan pada filter ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dihasilkan otomatis oleh Sistem Informasi UKS (Laravel 12).
    </div>
</body>
</html>
