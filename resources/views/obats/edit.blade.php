@extends('layouts.app')

@section('title', 'Ubah Obat')
@section('header', 'Ubah Data Obat & P3K')

@section('content')
    <div class="max-w-3xl bg-white rounded-lg border border-gray-200 p-6">
        <form method="POST" action="{{ route('obats.update', $obat) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')
            @include('obats._form', ['obat' => $obat])

            <div class="pt-4 border-t border-gray-200 flex justify-end gap-2.5">
                <a href="{{ route('obats.index') }}" class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50 text-sm font-medium">Batal</a>
                <button type="submit" class="px-4 py-2 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium cursor-pointer">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
