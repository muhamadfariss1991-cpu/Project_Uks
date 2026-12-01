@extends('layouts.app')

@section('title', 'Detail Kunjungan')
@section('header', 'Detail Transaksi Kunjungan UKS')

@section('content')
    <div class="max-w-3xl bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-5 border-b border-slate-100">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Waktu Kunjungan</p>
                <h3 class="text-lg font-bold text-slate-900 mt-0.5">
                    {{ $kunjungan->tanggal_kunjungan->translatedFormat('l, d F Y • H:i') }} WITA
                </h3>
            </div>
            <x-status-badge :status="$kunjungan->status" class="text-sm px-3.5 py-1" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/70">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Data Siswa</p>
                <a href="{{ route('siswas.show', $kunjungan->siswa) }}" class="text-base font-bold text-slate-900 hover:text-blue-600">
                    {{ $kunjungan->siswa?->nama ?? '-' }}
                </a>
                <p class="text-xs text-slate-600 mt-1">NIS: {{ $kunjungan->siswa?->nis }} • {{ $kunjungan->siswa?->kelas }}</p>
                @if ($kunjungan->siswa?->riwayat_alergi)
                    <p class="mt-2 text-xs font-semibold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-lg inline-block">
                        Alergi: {{ $kunjungan->siswa->riwayat_alergi }}
                    </p>
                @endif
            </div>

            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/70 flex items-center gap-4">
                @if ($kunjungan->obat?->gambar)
                    <img src="{{ asset('storage/'.$kunjungan->obat->gambar) }}" alt="{{ $kunjungan->obat->nama_obat }}"
                         class="w-16 h-16 rounded-xl object-cover border border-slate-200 shrink-0">
                @endif
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Obat Diberikan</p>
                    <a href="{{ route('obats.show', $kunjungan->obat) }}" class="text-base font-bold text-slate-900 hover:text-blue-600">
                        {{ $kunjungan->obat?->nama_obat ?? '-' }}
                    </a>
                    <p class="text-xs text-slate-600 mt-1">
                        Jumlah: <span class="font-bold text-slate-800">{{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat?->satuan }}</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="space-y-4 text-sm">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Keluhan yang Dialami</p>
                <p class="text-slate-800 bg-slate-50 p-3.5 rounded-xl border border-slate-100">{{ $kunjungan->keluhan }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Tindakan Pertolongan Pertama</p>
                <p class="text-slate-800 bg-slate-50 p-3.5 rounded-xl border border-slate-100">{{ $kunjungan->tindakan ?: '-' }}</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Catatan Tambahan</p>
                    <p class="text-slate-700">{{ $kunjungan->catatan ?: '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Dicatat Oleh Petugas</p>
                    <p class="font-semibold text-slate-800">{{ $kunjungan->petugas?->name ?? 'Sistem' }}</p>
                </div>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
            <a href="{{ route('kunjungans.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-semibold">
                &larr; Kembali
            </a>
            <a href="{{ route('kunjungans.edit', $kunjungan) }}" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold">
                Ubah Kunjungan
            </a>
        </div>
    </div>
@endsection
