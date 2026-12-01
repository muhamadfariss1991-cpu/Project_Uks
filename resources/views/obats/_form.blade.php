<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label for="kode_obat" class="block text-sm font-medium text-gray-700 mb-1">Kode Obat <span class="text-blue-600">*</span></label>
        <input id="kode_obat" name="kode_obat" type="text" value="{{ old('kode_obat', $obat->kode_obat ?? '') }}" required
               placeholder="Contoh: OBT-009"
               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none @error('kode_obat') border-blue-500 @enderror">
        @error('kode_obat') <p class="mt-1 text-xs text-blue-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="nama_obat" class="block text-sm font-medium text-gray-700 mb-1">Nama Obat / P3K <span class="text-blue-600">*</span></label>
        <input id="nama_obat" name="nama_obat" type="text" value="{{ old('nama_obat', $obat->nama_obat ?? '') }}" required
               placeholder="Contoh: Paracetamol 500mg"
               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none @error('nama_obat') border-blue-500 @enderror">
        @error('nama_obat') <p class="mt-1 text-xs text-blue-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="kategori" class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-blue-600">*</span></label>
        <select id="kategori" name="kategori" required
                class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm bg-white focus:border-blue-600 focus:outline-none @error('kategori') border-blue-500 @enderror">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($kategoriList as $kat)
                <option value="{{ $kat }}" @selected(old('kategori', $obat->kategori ?? '') === $kat)>{{ $kat }}</option>
            @endforeach
        </select>
        @error('kategori') <p class="mt-1 text-xs text-blue-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-2 gap-3">
        <div>
            <label for="stok" class="block text-sm font-medium text-gray-700 mb-1">Stok <span class="text-blue-600">*</span></label>
            <input id="stok" name="stok" type="number" min="0" value="{{ old('stok', $obat->stok ?? 0) }}" required
                   class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none @error('stok') border-blue-500 @enderror">
            @error('stok') <p class="mt-1 text-xs text-blue-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="satuan" class="block text-sm font-medium text-gray-700 mb-1">Satuan <span class="text-blue-600">*</span></label>
            <select id="satuan" name="satuan" required
                    class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm bg-white focus:border-blue-600 focus:outline-none @error('satuan') border-blue-500 @enderror">
                <option value="">-- Pilih --</option>
                @foreach ($satuanList as $satuan)
                    <option value="{{ $satuan }}" @selected(old('satuan', $obat->satuan ?? '') === $satuan)>{{ $satuan }}</option>
                @endforeach
            </select>
            @error('satuan') <p class="mt-1 text-xs text-blue-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="tanggal_kadaluarsa" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Kadaluarsa</label>
        <input id="tanggal_kadaluarsa" name="tanggal_kadaluarsa" type="date"
               value="{{ old('tanggal_kadaluarsa', isset($obat) && $obat->tanggal_kadaluarsa ? $obat->tanggal_kadaluarsa->format('Y-m-d') : '') }}"
               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none @error('tanggal_kadaluarsa') border-blue-500 @enderror">
        @error('tanggal_kadaluarsa') <p class="mt-1 text-xs text-blue-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="gambar" class="block text-sm font-medium text-gray-700 mb-1">Gambar Obat (Opsional)</label>
        <input id="gambar" name="gambar" type="file" accept="image/png,image/jpeg,image/webp" onchange="previewObatImage(event)"
               class="w-full rounded-md border border-gray-300 px-2.5 py-1.5 text-sm file:mr-3 file:py-1 file:px-2.5 file:rounded file:border-0 file:bg-gray-100 file:text-gray-700 file:font-medium @error('gambar') border-blue-500 @enderror">
        <p class="mt-1 text-xs text-gray-400">JPG, PNG, atau WEBP maksimal 2 MB.</p>
        @error('gambar') <p class="mt-1 text-xs text-blue-600">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <div id="preview-wrapper" class="{{ isset($obat) && $obat->gambar ? '' : 'hidden' }} flex items-center gap-4 p-3 rounded-md bg-gray-50 border border-gray-200">
            <img id="preview-image"
                 src="{{ isset($obat) && $obat->gambar ? asset('storage/'.$obat->gambar) : '' }}"
                 alt="Preview Gambar"
                 class="w-16 h-16 rounded object-cover border border-gray-200 bg-white">
            <div class="text-xs text-gray-600 space-y-1">
                <p class="font-medium text-gray-800">Preview Gambar</p>
                @if (isset($obat) && $obat->gambar)
                    <label class="inline-flex items-center gap-1.5 text-blue-600 cursor-pointer">
                        <input type="checkbox" name="hapus_gambar" value="1" class="rounded border-gray-300">
                        <span>Hapus gambar saat ini</span>
                    </label>
                @endif
            </div>
        </div>
    </div>

    <div class="sm:col-span-2">
        <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">Keterangan / Aturan Pakai</label>
        <textarea id="keterangan" name="keterangan" rows="3" placeholder="Keterangan atau aturan pakai obat"
                  class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none @error('keterangan') border-blue-500 @enderror">{{ old('keterangan', $obat->keterangan ?? '') }}</textarea>
        @error('keterangan') <p class="mt-1 text-xs text-blue-600">{{ $message }}</p> @enderror
    </div>
</div>

<script>
    function previewObatImage(event) {
        const file = event.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('preview-image').src = e.target.result;
            document.getElementById('preview-wrapper').classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
</script>
