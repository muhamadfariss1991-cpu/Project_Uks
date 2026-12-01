@extends('layouts.app')

@section('title', 'Detail Obat')
@section('header', 'Detail Data Obat')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="bg-white rounded-lg border border-gray-200 p-5 h-fit">
            @if ($obat->gambar)
                <img src="{{ asset('storage/'.$obat->gambar) }}" alt="{{ $obat->nama_obat }}"
                     class="w-full h-44 object-cover rounded border border-gray-200 mb-4">
            @endif

            <span class="text-xs font-mono text-gray-500">{{ $obat->kode_obat }}</span>
            <h2 class="text-base font-bold text-gray-900">{{ $obat->nama_obat }}</h2>
            <p class="text-xs text-gray-500 mt-0.5">{{ $obat->kategori }}</p>

            <dl class="mt-4 pt-4 border-t border-gray-100 space-y-2.5 text-sm">
                <div class="flex justify-between">
                    <dt class="text-gray-500">Stok</dt>
                    <dd class="font-semibold text-gray-900">{{ $obat->stok }} {{ $obat->satuan }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Status</dt>
                    <dd class="font-medium text-gray-800">{{ $obat->status_stok }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Kadaluarsa</dt>
                    <dd class="text-gray-800">{{ $obat->tanggal_kadaluarsa ? $obat->tanggal_kadaluarsa->format('d/m/Y') : '-' }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500 mb-0.5">Keterangan</dt>
                    <dd class="text-gray-800 text-xs leading-relaxed">{{ $obat->keterangan ?: '-' }}</dd>
                </div>
            </dl>

            <div class="mt-5 pt-4 border-t border-gray-100 flex gap-2">
                <a href="{{ route('obats.index') }}" class="flex-1 text-center px-3 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50 text-xs font-medium">Kembali</a>
                <a href="{{ route('obats.edit', $obat) }}" class="flex-1 text-center px-3 py-2 rounded-md bg-amber-500 hover:bg-amber-600 text-white text-xs font-medium">Ubah Data</a>
            </div>
        </div>

        <div class="lg:col-span-2 bg-white rounded-lg border border-gray-200 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-200">
                <h2 class="text-sm font-semibold text-gray-800">Riwayat Pemberian Obat ({{ $obat->kunjungans->count() }}x)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-xs text-gray-600 uppercase border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-2.5">Tanggal</th>
                            <th class="px-4 py-2.5">Siswa</th>
                            <th class="px-4 py-2.5">Keluhan</th>
                            <th class="px-4 py-2.5 text-center">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($obat->kunjungans as $kunjungan)
                            <tr>
                                <td class="px-4 py-3 text-xs text-gray-500 whitespace-nowrap">{{ $kunjungan->tanggal_kunjungan->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('siswas.show', $kunjungan->siswa) }}" class="font-medium text-gray-900 hover:text-blue-700">{{ $kunjungan->siswa?->nama ?? '-' }}</a>
                                    <div class="text-xs text-gray-500">{{ $kunjungan->siswa?->kelas }}</div>
                                </td>
                                <td class="px-4 py-3 text-gray-700">{{ $kunjungan->keluhan }}</td>
                                <td class="px-4 py-3 text-center font-medium text-gray-800">{{ $kunjungan->jumlah_obat }} {{ $obat->satuan }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-gray-400">Obat ini belum pernah digunakan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
