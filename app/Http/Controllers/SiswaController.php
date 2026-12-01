<?php

namespace App\Http\Controllers;

use App\Http\Requests\SiswaRequest;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function index(Request $request): View
    {
        $query = Siswa::withCount('kunjungans');

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('nis', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('kelas', 'like', "%{$search}%");
            });
        }

        if ($kelas = $request->input('kelas')) {
            $query->where('kelas', $kelas);
        }

        if ($jk = $request->input('jenis_kelamin')) {
            $query->where('jenis_kelamin', $jk);
        }

        $siswas = $query->orderBy('nama')->paginate(10)->withQueryString();
        $kelasList = Siswa::query()->select('kelas')->distinct()->orderBy('kelas')->pluck('kelas');

        return view('siswas.index', compact('siswas', 'kelasList'));
    }

    public function create(): View
    {
        return view('siswas.create');
    }

    public function store(SiswaRequest $request): RedirectResponse
    {
        Siswa::create($request->validated());

        return redirect()->route('siswas.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(Siswa $siswa): View
    {
        $siswa->load(['kunjungans' => function ($query) {
            $query->with(['obat', 'petugas'])->latest('tanggal_kunjungan');
        }]);

        return view('siswas.show', compact('siswa'));
    }

    public function edit(Siswa $siswa): View
    {
        return view('siswas.edit', compact('siswa'));
    }

    public function update(SiswaRequest $request, Siswa $siswa): RedirectResponse
    {
        $siswa->update($request->validated());

        return redirect()->route('siswas.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa): RedirectResponse
    {
        $siswa->delete();

        return redirect()->route('siswas.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}
