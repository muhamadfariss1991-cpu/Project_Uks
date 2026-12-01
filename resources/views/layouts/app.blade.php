<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Informasi UKS')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 text-gray-800 flex flex-col">
    {{-- Navbar --}}
    <header class="bg-white border-b border-gray-200 sticky top-0 z-30">
        <div class="h-1 bg-blue-700"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-8">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-md bg-blue-700 text-white flex items-center justify-center font-bold text-lg leading-none">+</span>
                        <span class="font-bold text-gray-900 text-base tracking-tight">Sistem Informasi UKS</span>
                    </a>

                    <nav class="hidden md:flex items-center gap-1">
                        <a href="{{ route('dashboard') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('kunjungans.index') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('kunjungans.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                            Data Kunjungan
                        </a>
                        <a href="{{ route('siswas.index') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('siswas.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                            Data Siswa
                        </a>
                        <a href="{{ route('obats.index') }}"
                           class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('obats.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                            Data Obat
                        </a>
                    </nav>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('kunjungans.create') }}"
                       class="inline-flex items-center px-3.5 py-2 rounded-md bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium">
                        + Catat Kunjungan
                    </a>
                    <button type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')"
                            class="md:hidden p-2 rounded-md border border-gray-300 text-gray-600 hover:bg-gray-50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Mobile Menu --}}
            <nav id="mobile-menu" class="hidden md:hidden pb-3 pt-2 border-t border-gray-100 space-y-1">
                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700' : 'text-gray-600' }}">Dashboard</a>
                <a href="{{ route('kunjungans.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('kunjungans.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600' }}">Data Kunjungan</a>
                <a href="{{ route('siswas.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('siswas.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600' }}">Data Siswa</a>
                <a href="{{ route('obats.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('obats.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600' }}">Data Obat</a>
            </nav>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="mb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <h1 class="text-xl font-bold text-gray-900">@yield('header', 'Dashboard')</h1>
            <span class="text-xs text-gray-500">{{ now()->translatedFormat('l, d F Y') }}</span>
        </div>

        @if (session('success'))
            <div class="mb-5 rounded-md bg-emerald-50 border border-emerald-300 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-xs font-semibold text-emerald-700 hover:underline ml-4">Tutup</button>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 rounded-md bg-blue-50 border border-blue-300 px-4 py-3 text-sm text-blue-800 flex items-center justify-between">
                <span>{{ session('error') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-xs font-semibold text-blue-700 hover:underline ml-4">Tutup</button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t border-gray-200 py-4 text-center text-xs text-gray-500">
        Sistem Informasi Unit Kesehatan Sekolah (UKS) &copy; {{ date('Y') }}
    </footer>

    @stack('scripts')
</body>
</html>
