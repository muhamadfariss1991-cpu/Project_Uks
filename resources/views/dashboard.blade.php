@extends('layouts.app')

@section('title', 'Dashboard - Sistem Informasi UKS')
@section('header', 'Dashboard UKS')

@section('content')
    {{-- Ringkasan Angka --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg border border-gray-200 p-4">
            <p class="text-xs font-medium text-gray-500 uppercase">Kunjungan Hari Ini</p>
            <p class="mt-1.5 text-2xl font-bold text-gray-900">{{ $kunjunganHariIni }}</p>
            <p class="mt-1 text-xs text-gray-500">Bulan ini: {{ $kunjunganBulanIni }} | Total: {{ $totalKunjungan }}</p>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 p-4">
            <p class="text-xs font-medium text-gray-500 uppercase">Jumlah Siswa Terdaftar</p>
            <p class="mt-1.5 text-2xl font-bold text-gray-900">{{ $totalSiswa }}</p>
            <p class="mt-1 text-xs text-gray-500">Istirahat di UKS hari ini: {{ $sedangIstirahatCount }}</p>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 p-4">
            <p class="text-xs font-medium text-gray-500 uppercase">Jenis Obat &amp; P3K</p>
            <p class="mt-1.5 text-2xl font-bold text-gray-900">{{ $totalJenisObat }}</p>
            <p class="mt-1 text-xs text-gray-500">Total stok tersedia: {{ number_format($totalStokObat) }}</p>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 p-4">
            <p class="text-xs font-medium text-gray-500 uppercase">Stok Menipis (&le; 10)</p>
            <p class="mt-1.5 text-2xl font-bold {{ $obatMenipisCount > 0 ? 'text-amber-600' : 'text-gray-900' }}">{{ $obatMenipisCount }}</p>
            <p class="mt-1 text-xs text-gray-500">Item perlu pengisian ulang</p>
        </div>
    </div>

    {{-- Grafik --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">
        <div class="lg:col-span-2 bg-white rounded-lg border border-gray-200 p-5">
            <h2 class="text-sm font-semibold text-gray-800 mb-3">Grafik Kunjungan 7 Hari Terakhir</h2>
            <div class="h-60">
                <canvas id="visitsChart"></canvas>
            </div>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 p-5">
            <h2 class="text-sm font-semibold text-gray-800 mb-3">Obat Sering Digunakan</h2>
            <div class="h-60">
                <canvas id="topObatChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Tabel Kunjungan Terbaru & Stok Menipis --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 bg-white rounded-lg border border-gray-200 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-200 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-gray-800">Kunjungan Terbaru</h2>
                <a href="{{ route('kunjungans.index') }}" class="text-xs font-medium text-blue-700 hover:underline">Lihat semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-xs text-gray-600 uppercase border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-2.5">Tanggal</th>
                            <th class="px-4 py-2.5">Siswa</th>
                            <th class="px-4 py-2.5">Keluhan</th>
                            <th class="px-4 py-2.5">Obat</th>
                            <th class="px-4 py-2.5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($recentKunjungans as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-xs text-gray-500 whitespace-nowrap">
                                    {{ $item->tanggal_kunjungan->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('kunjungans.show', $item) }}" class="font-medium text-gray-900 hover:text-blue-700">
                                        {{ $item->siswa?->nama ?? '-' }}
                                    </a>
                                    <div class="text-xs text-gray-500">{{ $item->siswa?->kelas }}</div>
                                </td>
                                <td class="px-4 py-3 text-gray-700 max-w-xs truncate">{{ $item->keluhan }}</td>
                                <td class="px-4 py-3 text-gray-700 whitespace-nowrap">
                                    {{ $item->obat?->nama_obat ?? '-' }} ({{ $item->jumlah_obat }})
                                </td>
                                <td class="px-4 py-3">
                                    <x-status-badge :status="$item->status" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-400">Belum ada data kunjungan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden h-fit">
            <div class="px-5 py-3.5 border-b border-gray-200 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-gray-800">Stok Obat Menipis</h2>
                <a href="{{ route('obats.index', ['status_stok' => 'menipis']) }}" class="text-xs font-medium text-blue-700 hover:underline">Kelola</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse ($lowStockObats as $obat)
                    <div class="px-5 py-3 flex items-center justify-between text-sm">
                        <div>
                            <a href="{{ route('obats.show', $obat) }}" class="font-medium text-gray-800 hover:text-blue-700">{{ $obat->nama_obat }}</a>
                            <div class="text-xs text-gray-500">{{ $obat->kode_obat }}</div>
                        </div>
                        <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $obat->stok <= 0 ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-800' }}">
                            {{ $obat->stok }} {{ $obat->satuan }}
                        </span>
                    </div>
                @empty
                    <div class="px-5 py-6 text-center text-xs text-gray-400">Semua stok obat aman.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (typeof window.Chart === 'undefined') return;

        new window.Chart(document.getElementById('visitsChart'), {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Kunjungan',
                    data: @json($chartCounts),
                    backgroundColor: '#1d4ed8',
                    borderRadius: 4,
                    maxBarThickness: 36,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } },
                    x: { grid: { display: false } }
                }
            }
        });

        new window.Chart(document.getElementById('topObatChart'), {
            type: 'bar',
            data: {
                labels: @json($topObatLabels),
                datasets: [{
                    label: 'Dipakai',
                    data: @json($topObatCounts),
                    backgroundColor: '#334155',
                    borderRadius: 4,
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, ticks: { precision: 0 } },
                    y: { grid: { display: false } }
                }
            }
        });
    });
</script>
@endpush
