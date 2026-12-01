<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label for="nis" class="block text-sm font-medium text-gray-700 mb-1">NIS <span class="text-blue-600">*</span></label>
        <input id="nis" name="nis" type="text" value="{{ old('nis', $siswa->nis ?? '') }}" required
               placeholder="Contoh: 2025011"
               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none @error('nis') border-blue-500 @enderror">
        @error('nis') <p class="mt-1 text-xs text-blue-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-blue-600">*</span></label>
        <input id="nama" name="nama" type="text" value="{{ old('nama', $siswa->nama ?? '') }}" required
               placeholder="Contoh: Budi Santoso"
               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none @error('nama') border-blue-500 @enderror">
        @error('nama') <p class="mt-1 text-xs text-blue-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="kelas" class="block text-sm font-medium text-gray-700 mb-1">Kelas <span class="text-blue-600">*</span></label>
        <input id="kelas" name="kelas" type="text" value="{{ old('kelas', $siswa->kelas ?? '') }}" required
               placeholder="Contoh: XI PPLG 1"
               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none @error('kelas') border-blue-500 @enderror">
        @error('kelas') <p class="mt-1 text-xs text-blue-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="jenis_kelamin" class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin <span class="text-blue-600">*</span></label>
        <select id="jenis_kelamin" name="jenis_kelamin" required
                class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm bg-white focus:border-blue-600 focus:outline-none @error('jenis_kelamin') border-blue-500 @enderror">
            <option value="">-- Pilih --</option>
            <option value="L" @selected(old('jenis_kelamin', $siswa->jenis_kelamin ?? '') === 'L')>Laki-laki</option>
            <option value="P" @selected(old('jenis_kelamin', $siswa->jenis_kelamin ?? '') === 'P')>Perempuan</option>
        </select>
        @error('jenis_kelamin') <p class="mt-1 text-xs text-blue-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="no_telp" class="block text-sm font-medium text-gray-700 mb-1">No. HP Siswa / Orang Tua</label>
        <input id="no_telp" name="no_telp" type="text" value="{{ old('no_telp', $siswa->no_telp ?? '') }}"
               placeholder="081234567890"
               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none @error('no_telp') border-blue-500 @enderror">
        @error('no_telp') <p class="mt-1 text-xs text-blue-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="riwayat_alergi" class="block text-sm font-medium text-gray-700 mb-1">Riwayat Alergi</label>
        <input id="riwayat_alergi" name="riwayat_alergi" type="text" value="{{ old('riwayat_alergi', $siswa->riwayat_alergi ?? '') }}"
               placeholder="Kosongkan jika tidak ada"
               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none @error('riwayat_alergi') border-blue-500 @enderror">
        @error('riwayat_alergi') <p class="mt-1 text-xs text-blue-600">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
        <textarea id="alamat" name="alamat" rows="3" placeholder="Alamat lengkap siswa"
                  class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none @error('alamat') border-blue-500 @enderror">{{ old('alamat', $siswa->alamat ?? '') }}</textarea>
        @error('alamat') <p class="mt-1 text-xs text-blue-600">{{ $message }}</p> @enderror
    </div>
</div>
