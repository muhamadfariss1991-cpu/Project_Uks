@extends('layouts.app')

@section('title', 'Data Kunjungan UKS')
@section('header', 'Riwayat Kunjungan & Pemberian Obat')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <p class="text-sm text-slate-500">Catat dan pantau kunjungan siswa ke UKS beserta keluhan dan obat yang diberikan.</p>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('kunjungans.export.pdf', request()->query()) }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl border border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs sm:text-sm font-semibold transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m.75 12l3 3m0 0l3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
                Export PDF
            </a>
            <a href="{{ route('kunjungans.export.excel', request()->query()) }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs sm:text-sm font-semibold transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 01-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0112 18.375m9.75-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 8.25c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m17.25-3.75h-7.5c-.621 0-1.125.504-1.125 1.125m8.625-1.125c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125" />
                </svg>
                Export Excel
            </a>
            <a href="{{ route('kunjungans.create') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-semibold shadow-sm shadow-blue-600/20 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Catat Kunjungan
            </a>
        </div>
    </div>

    {{-- Search & Filter --}}
    <form method="GET" action="{{ route('kunjungans.index') }}" class="bg-white rounded-2xl border border-slate-200/80 p-4 mb-6 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div class="lg:col-span-2">
                <label class="block text-[11px] font-semibold text-slate-400 uppercase mb-1">Pencarian</label>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama siswa, NIS, keluhan, atau obat..."
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-400 uppercase mb-1">Status</label>
                <select name="status" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none">
                    <option value="">Semua Status</option>
                    @foreach ($statusList as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-400 uppercase mb-1">Obat</label>
                <select name="obat_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none">
                    <option value="">Semua Obat</option>
                    @foreach ($obatList as $ob)
                        <option value="{{ $ob->id }}" @selected((string) request('obat_id') === (string) $ob->id)>{{ $ob->nama_obat }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-400 uppercase mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}"
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-400 uppercase mb-1">Sampai Tanggal</label>
                <div class="flex gap-2">
                    <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none">
                </div>
            </div>
        </div>
        <div class="mt-3 flex items-center justify-end gap-2">
            @if (request()->hasAny(['q', 'status', 'obat_id', 'tanggal_dari', 'tanggal_sampai']))
                <a href="{{ route('kunjungans.index') }}" class="px-3.5 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold">
                    Reset Filter
                </a>
            @endif
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition cursor-pointer">
                Terapkan Filter
            </button>
        </div>
    </form>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Waktu Kunjungan</th>
                        <th class="px-5 py-3.5 font-semibold">Siswa</th>
                        <th class="px-5 py-3.5 font-semibold">Keluhan</th>
                        <th class="px-5 py-3.5 font-semibold">Obat Diberikan</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($kunjungans as $kunjungan)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="font-semibold text-slate-800 block">{{ $kunjungan->tanggal_kunjungan->format('d/m/Y') }}</span>
                                <span class="text-xs text-slate-400">{{ $kunjungan->tanggal_kunjungan->format('H:i') }} WITA</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <a href="{{ route('siswas.show', $kunjungan->siswa) }}" class="font-semibold text-slate-900 hover:text-blue-600">
                                    {{ $kunjungan->siswa?->nama ?? '-' }}
                                </a>
                                <p class="text-xs text-slate-500">{{ $kunjungan->siswa?->nis }} • {{ $kunjungan->siswa?->kelas }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-slate-700 max-w-xs">
                                <p class="line-clamp-2">{{ $kunjungan->keluhan }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="font-semibold text-slate-800">{{ $kunjungan->obat?->nama_obat ?? '-' }}</span>
                                <span class="block text-xs text-slate-500">{{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat?->satuan }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <x-status-badge :status="$kunjungan->status" />
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('kunjungans.show', $kunjungan) }}"
                                       class="px-2.5 py-1.5 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold">
                                        Detail
                                    </a>
                                    <a href="{{ route('kunjungans.edit', $kunjungan) }}"
                                       class="px-2.5 py-1.5 rounded-lg border border-amber-200 bg-amber-50 text-amber-700 hover:bg-amber-100 text-xs font-semibold">
                                        Ubah
                                    </a>
                                    <form method="POST" action="{{ route('kunjungans.destroy', $kunjungan) }}"
                                          onsubmit="return confirm('Hapus data kunjungan ini? Stok obat akan dikembalikan otomatis.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-2.5 py-1.5 rounded-lg border border-blue-200 bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-semibold cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-400">
                                Belum ada data kunjungan yang cocok dengan filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($kunjungans->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $kunjungans->links() }}
            </div>
        @endif
    </div>
@endsection
