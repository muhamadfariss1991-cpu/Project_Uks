@extends('layouts.app')

@section('title', 'Data Obat & P3K')
@section('header', 'Data Obat & P3K')

@section('content')
    <div class="bg-white rounded-lg border border-gray-200 p-4 mb-4 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <form method="GET" action="{{ route('obats.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode atau nama obat..."
                   class="w-full sm:w-64 rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none">
            <select name="kategori" class="rounded-md border border-gray-300 px-3 py-2 text-sm bg-white focus:border-blue-600 focus:outline-none">
                <option value="">Semua Kategori</option>
                @foreach ($kategoriList as $kat)
                    <option value="{{ $kat }}" @selected(request('kategori') === $kat)>{{ $kat }}</option>
                @endforeach
            </select>
            <select name="status_stok" class="rounded-md border border-gray-300 px-3 py-2 text-sm bg-white focus:border-blue-600 focus:outline-none">
                <option value="">Semua Stok</option>
                <option value="tersedia" @selected(request('status_stok') === 'tersedia')>Tersedia (&gt; 10)</option>
                <option value="menipis" @selected(request('status_stok') === 'menipis')>Menipis (1 - 10)</option>
                <option value="habis" @selected(request('status_stok') === 'habis')>Habis (0)</option>
            </select>
            <button type="submit" class="px-3.5 py-2 rounded-md bg-gray-800 hover:bg-gray-900 text-white text-sm font-medium cursor-pointer">
                Cari
            </button>
            @if (request()->hasAny(['q', 'kategori', 'status_stok']))
                <a href="{{ route('obats.index') }}" class="px-3 py-2 rounded-md border border-gray-300 text-gray-600 hover:bg-gray-50 text-sm">
                    Reset
                </a>
            @endif
        </form>

        <a href="{{ route('obats.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium">
            + Tambah Obat
        </a>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-xs text-gray-600 uppercase border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3">Foto</th>
                        <th class="px-4 py-3">Kode</th>
                        <th class="px-4 py-3">Nama Obat</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Stok</th>
                        <th class="px-4 py-3">Kadaluarsa</th>
                        <th class="px-4 py-3 text-center">Dipakai</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($obats as $obat)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2.5">
                                @if ($obat->gambar)
                                    <img src="{{ asset('storage/'.$obat->gambar) }}" alt="{{ $obat->nama_obat }}"
                                         class="w-11 h-11 rounded object-cover border border-gray-200">
                                @else
                                    <div class="w-11 h-11 rounded bg-gray-100 text-gray-400 flex items-center justify-center border border-gray-200 text-[10px]">
                                        -
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-mono text-xs text-gray-600">{{ $obat->kode_obat }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">
                                <a href="{{ route('obats.show', $obat) }}" class="hover:text-blue-700">{{ $obat->nama_obat }}</a>
                            </td>
                            <td class="px-4 py-3 text-gray-700">{{ $obat->kategori }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $stockClass = match (true) {
                                        $obat->stok <= 0 => 'bg-blue-100 text-blue-700',
                                        $obat->stok <= 10 => 'bg-amber-100 text-amber-800',
                                        default => 'bg-emerald-100 text-emerald-700',
                                    };
                                @endphp
                                <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $stockClass }}">
                                    {{ $obat->stok }} {{ $obat->satuan }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-600">
                                {{ $obat->tanggal_kadaluarsa ? $obat->tanggal_kadaluarsa->format('d/m/Y') : '-' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-0.5 rounded bg-gray-100 text-gray-700 text-xs font-medium">{{ $obat->kunjungans_count }}x</span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('obats.show', $obat) }}" class="px-2.5 py-1 rounded border border-gray-300 text-gray-700 hover:bg-gray-50 text-xs font-medium">Lihat</a>
                                    <a href="{{ route('obats.edit', $obat) }}" class="px-2.5 py-1 rounded border border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100 text-xs font-medium">Ubah</a>
                                    <form method="POST" action="{{ route('obats.destroy', $obat) }}" class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus data obat {{ $obat->nama_obat }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded border border-blue-300 bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-medium cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-400">Data obat tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($obats->hasPages())
            <div class="px-4 py-3 border-t border-gray-200">
                {{ $obats->links() }}
            </div>
        @endif
    </div>
@endsection
