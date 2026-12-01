<?php

namespace App\Http\Controllers;

use App\Http\Requests\ObatRequest;
use App\Models\Obat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ObatController extends Controller
{
    public function index(Request $request): View
    {
        $query = Obat::withCount('kunjungans');

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('kode_obat', 'like', "%{$search}%")
                    ->orWhere('nama_obat', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        if ($kategori = $request->input('kategori')) {
            $query->where('kategori', $kategori);
        }

        if ($statusStok = $request->input('status_stok')) {
            match ($statusStok) {
                'habis' => $query->where('stok', '<=', 0),
                'menipis' => $query->whereBetween('stok', [1, 10]),
                'tersedia' => $query->where('stok', '>', 10),
                default => null,
            };
        }

        $obats = $query->orderBy('nama_obat')->paginate(10)->withQueryString();
        $kategoriList = Obat::KATEGORI_LIST;

        return view('obats.index', compact('obats', 'kategoriList'));
    }

    public function create(): View
    {
        return view('obats.create', [
            'kategoriList' => Obat::KATEGORI_LIST,
            'satuanList' => Obat::SATUAN_LIST,
        ]);
    }

    public function store(ObatRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['hapus_gambar']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('obats', 'public');
        }

        Obat::create($data);

        return redirect()->route('obats.index')
            ->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function show(Obat $obat): View
    {
        $obat->load(['kunjungans' => function ($query) {
            $query->with(['siswa', 'petugas'])->latest('tanggal_kunjungan');
        }]);

        return view('obats.show', compact('obat'));
    }

    public function edit(Obat $obat): View
    {
        return view('obats.edit', [
            'obat' => $obat,
            'kategoriList' => Obat::KATEGORI_LIST,
            'satuanList' => Obat::SATUAN_LIST,
        ]);
    }

    public function update(ObatRequest $request, Obat $obat): RedirectResponse
    {
        $data = $request->validated();
        $removeImage = $request->boolean('hapus_gambar');
        unset($data['hapus_gambar']);

        if ($request->hasFile('gambar')) {
            if ($obat->gambar && Storage::disk('public')->exists($obat->gambar)) {
                Storage::disk('public')->delete($obat->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('obats', 'public');
        } elseif ($removeImage) {
            if ($obat->gambar && Storage::disk('public')->exists($obat->gambar)) {
                Storage::disk('public')->delete($obat->gambar);
            }
            $data['gambar'] = null;
        } else {
            unset($data['gambar']);
        }

        $obat->update($data);

        return redirect()->route('obats.index')
            ->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Obat $obat): RedirectResponse
    {
        if ($obat->gambar && Storage::disk('public')->exists($obat->gambar)) {
            Storage::disk('public')->delete($obat->gambar);
        }

        $obat->delete();

        return redirect()->route('obats.index')
            ->with('success', 'Data obat berhasil dihapus.');
    }
}
