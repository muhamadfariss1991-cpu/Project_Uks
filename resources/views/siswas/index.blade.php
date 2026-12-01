@extends('layouts.app')

@section('title', 'Data Siswa')
@section('header', 'Data Siswa')

@section('content')
    <div class="bg-white rounded-lg border border-gray-200 p-4 mb-4 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <form method="GET" action="{{ route('siswas.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari NIS, nama, atau kelas..."
                   class="w-full sm:w-64 rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none">
            <select name="kelas" class="rounded-md border border-gray-300 px-3 py-2 text-sm bg-white focus:border-blue-600 focus:outline-none">
                <option value="">Semua Kelas</option>
                @foreach ($kelasList as $kelas)
                    <option value="{{ $kelas }}" @selected(request('kelas') === $kelas)>{{ $kelas }}</option>
                @endforeach
            </select>
            <select name="jenis_kelamin" class="rounded-md border border-gray-300 px-3 py-2 text-sm bg-white focus:border-blue-600 focus:outline-none">
                <option value="">L/P</option>
                <option value="L" @selected(request('jenis_kelamin') === 'L')>Laki-laki</option>
                <option value="P" @selected(request('jenis_kelamin') === 'P')>Perempuan</option>
            </select>
            <button type="submit" class="px-3.5 py-2 rounded-md bg-gray-800 hover:bg-gray-900 text-white text-sm font-medium cursor-pointer">
                Cari
            </button>
            @if (request()->hasAny(['q', 'kelas', 'jenis_kelamin']))
                <a href="{{ route('siswas.index') }}" class="px-3 py-2 rounded-md border border-gray-300 text-gray-600 hover:bg-gray-50 text-sm">
                    Reset
                </a>
            @endif
        </form>

        <a href="{{ route('siswas.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium">
            + Tambah Siswa
        </a>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-xs text-gray-600 uppercase border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3">NIS</th>
                        <th class="px-4 py-3">Nama Siswa</th>
                        <th class="px-4 py-3">Kelas</th>
                        <th class="px-4 py-3">L/P</th>
                        <th class="px-4 py-3">No. HP</th>
                        <th class="px-4 py-3">Alergi</th>
                        <th class="px-4 py-3 text-center">Kunjungan</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($siswas as $siswa)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-mono text-xs text-gray-700">{{ $siswa->nis }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">
                                <a href="{{ route('siswas.show', $siswa) }}" class="hover:text-blue-700">{{ $siswa->nama }}</a>
                            </td>
                            <td class="px-4 py-3 text-gray-700">{{ $siswa->kelas }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $siswa->jenis_kelamin }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $siswa->no_telp ?: '-' }}</td>
                            <td class="px-4 py-3 text-xs text-gray-600">{{ $siswa->riwayat_alergi ?: '-' }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-0.5 rounded bg-gray-100 text-gray-700 text-xs font-medium">{{ $siswa->kunjungans_count }}x</span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('siswas.show', $siswa) }}" class="px-2.5 py-1 rounded border border-gray-300 text-gray-700 hover:bg-gray-50 text-xs font-medium">Lihat</a>
                                    <a href="{{ route('siswas.edit', $siswa) }}" class="px-2.5 py-1 rounded border border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100 text-xs font-medium">Ubah</a>
                                    <form method="POST" action="{{ route('siswas.destroy', $siswa) }}" class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus data siswa {{ $siswa->nama }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded border border-blue-300 bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-medium cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-400">Data siswa tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($siswas->hasPages())
            <div class="px-4 py-3 border-t border-gray-200">
                {{ $siswas->links() }}
            </div>
        @endif
    </div>
@endsection
