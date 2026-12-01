@extends('layouts.app')

@section('title', 'Ubah Kunjungan')
@section('header', 'Ubah Data Kunjungan UKS')

@section('content')
    <div class="max-w-3xl bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-xs">
        <form method="POST" action="{{ route('kunjungans.update', $kunjungan) }}" class="space-y-6">
            @csrf
            @method('PUT')
            @include('kunjungans._form', ['kunjungan' => $kunjungan])

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('kunjungans.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-semibold">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-sm cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
