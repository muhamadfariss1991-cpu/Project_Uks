@extends('layouts.app')

@section('title', 'Detail Siswa')
@section('header', 'Detail Data Siswa')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="bg-white rounded-lg border border-gray-200 p-5 h-fit">
            <h2 class="text-base font-bold text-gray-900">{{ $siswa->nama }}</h2>
            <p class="text-xs text-gray-500 mt-0.5">NIS: {{ $siswa->nis }} • {{ $siswa->kelas }}</p>

            <dl class="mt-4 pt-4 border-t border-gray-100 space-y-2.5 text-sm">
                <div class="flex justify-between">
                    <dt class="text-gray-500">Jenis Kelamin</dt>
                    <dd class="font-medium text-gray-900">{{ $siswa->jenis_kelamin_label }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">No. HP</dt>
                    <dd class="font-medium text-gray-900">{{ $siswa->no_telp ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500 mb-0.5">Riwayat Alergi</dt>
                    <dd class="text-gray-800">{{ $siswa->riwayat_alergi ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-gray-500 mb-0.5">Alamat</dt>
                    <dd class="text-gray-800">{{ $siswa->alamat ?: '-' }}</dd>
                </div>
            </dl>

            <div class="mt-5 pt-4 border-t border-gray-100 flex gap-2">
                <a href="{{ route('siswas.index') }}" class="flex-1 text-center px-3 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50 text-xs font-medium">Kembali</a>
                <a href="{{ route('siswas.edit', $siswa) }}" class="flex-1 text-center px-3 py-2 rounded-md bg-amber-500 hover:bg-amber-600 text-white text-xs font-medium">Ubah Data</a>
            </div>
        </div>

        <div class="lg:col-span-2 bg-white rounded-lg border border-gray-200 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-200 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-gray-800">Riwayat Kunjungan ({{ $siswa->kunjungans->count() }}x)</h2>
                <a href="{{ route('kunjungans.create', ['siswa_id' => $siswa->id]) }}"
                   class="px-3 py-1.5 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-xs font-medium">
                    + Catat Kunjungan
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-xs text-gray-600 uppercase border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-2.5">Tanggal</th>
                            <th class="px-4 py-2.5">Keluhan</th>
                            <th class="px-4 py-2.5">Obat</th>
                            <th class="px-4 py-2.5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($siswa->kunjungans as $kunjungan)
                            <tr>
                                <td class="px-4 py-3 text-xs text-gray-500 whitespace-nowrap">{{ $kunjungan->tanggal_kunjungan->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3 text-gray-800">{{ $kunjungan->keluhan }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $kunjungan->obat?->nama_obat ?? '-' }} ({{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat?->satuan }})</td>
                                <td class="px-4 py-3"><x-status-badge :status="$kunjungan->status" /></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-gray-400">Belum ada riwayat kunjungan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
