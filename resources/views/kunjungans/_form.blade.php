@php
    $selectedSiswaId = old('siswa_id', $kunjungan->siswa_id ?? request('siswa_id'));
    $selectedSiswa = $siswas->firstWhere('id', $selectedSiswaId);
    $selectedObatId = old('obat_id', $kunjungan->obat_id ?? '');
    $selectedObat = $obats->firstWhere('id', $selectedObatId);
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div>
        <label for="siswa_search" class="block text-sm font-semibold text-slate-700 mb-1.5">Siswa yang Berkunjung <span class="text-blue-600">*</span></label>
        <div class="relative" data-autocomplete>
            <input id="siswa_search" type="text" autocomplete="off" required
                   value="{{ $selectedSiswa ? $selectedSiswa->nis.' — '.$selectedSiswa->nama.' ('.$selectedSiswa->kelas.')' : '' }}"
                   placeholder="Ketik NIS atau nama siswa..."
                   role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="siswa_options"
                   data-autocomplete-input
                   class="w-full rounded-xl border px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none {{ $errors->has('siswa_id') ? 'border-red-500' : 'border-slate-300' }}">
            <input type="hidden" id="siswa_id" name="siswa_id" value="{{ $selectedSiswa?->id }}" data-autocomplete-value>
            <ul id="siswa_options" role="listbox" class="hidden absolute z-20 mt-1 max-h-60 w-full overflow-y-auto rounded-xl border border-slate-200 bg-white py-1 shadow-lg">
            @foreach ($siswas as $s)
                <li id="siswa_option_{{ $s->id }}" role="option" aria-selected="false"
                    data-autocomplete-option data-value="{{ $s->id }}"
                    data-search="{{ $s->nis }} {{ $s->nama }} {{ $s->kelas }}"
                    data-display="{{ $s->nis }} — {{ $s->nama }} ({{ $s->kelas }})"
                    class="cursor-pointer px-3.5 py-2 text-sm text-slate-700 hover:bg-slate-100">
                    {{ $s->nis }} — {{ $s->nama }} ({{ $s->kelas }})
                </li>
            @endforeach
                <li data-autocomplete-empty class="hidden px-3.5 py-2 text-sm text-slate-500">Tidak ada siswa yang cocok.</li>
            </ul>
        </div>
        @error('siswa_id') <p class="mt-1 text-xs text-blue-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="tanggal_kunjungan" class="block text-sm font-semibold text-slate-700 mb-1.5">Tanggal & Waktu Kunjungan <span class="text-blue-600">*</span></label>
        <input id="tanggal_kunjungan" name="tanggal_kunjungan" type="datetime-local" required
               value="{{ old('tanggal_kunjungan', isset($kunjungan) ? $kunjungan->tanggal_kunjungan->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
               class="w-full rounded-xl border px-3.5 py-2.5 text-sm border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none @error('tanggal_kunjungan') ring-2 ring-red-500/20 @enderror">
        @error('tanggal_kunjungan') <p class="mt-1 text-xs text-blue-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="obat_search" class="block text-sm font-semibold text-slate-700 mb-1.5">Obat / P3K Diberikan <span class="text-blue-600">*</span></label>
        <div class="relative" data-autocomplete>
            <input id="obat_search" type="text" autocomplete="off" required
                   value="{{ $selectedObat ? $selectedObat->nama_obat.' (Stok: '.$selectedObat->stok.' '.$selectedObat->satuan.')' : '' }}"
                   placeholder="Ketik nama obat..."
                   role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="obat_options"
                   data-autocomplete-input
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none" @error('obat_id') style="border-color: #ef4444" @enderror>
            <input type="hidden" id="obat_id" name="obat_id" value="{{ $selectedObat?->id }}" data-autocomplete-value>
            <ul id="obat_options" role="listbox" class="hidden absolute z-20 mt-1 max-h-60 w-full overflow-y-auto rounded-xl border border-slate-200 bg-white py-1 shadow-lg">
            @foreach ($obats as $ob)
                <li id="obat_option_{{ $ob->id }}" role="option" aria-selected="false"
                    data-autocomplete-option data-value="{{ $ob->id }}"
                    data-search="{{ $ob->nama_obat }}"
                    data-display="{{ $ob->nama_obat }} (Stok: {{ $ob->stok }} {{ $ob->satuan }})"
                    class="cursor-pointer px-3.5 py-2 text-sm text-slate-700 hover:bg-slate-100">
                    {{ $ob->nama_obat }} (Stok: {{ $ob->stok }} {{ $ob->satuan }})
                </li>
            @endforeach
                <li data-autocomplete-empty class="hidden px-3.5 py-2 text-sm text-slate-500">Tidak ada obat yang cocok.</li>
            </ul>
        </div>
        @error('obat_id') <p class="mt-1 text-xs text-blue-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-2 gap-3">
        <div>
            <label for="jumlah_obat" class="block text-sm font-semibold text-slate-700 mb-1.5">Jumlah <span class="text-blue-600">*</span></label>
            <input id="jumlah_obat" name="jumlah_obat" type="number" min="1" max="100" required
                   value="{{ old('jumlah_obat', $kunjungan->jumlah_obat ?? 1) }}"
                     class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none" @error('jumlah_obat') style="border-color: #3b82f6" @enderror>
            @error('jumlah_obat') <p class="mt-1 text-xs text-blue-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="status" class="block text-sm font-semibold text-slate-700 mb-1.5">Status <span class="text-blue-600">*</span></label>
            <select id="status" name="status" required
                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none @error('status') ring-2 ring-red-500/20 @enderror"
                    style="border-color: {{ $errors->has('status') ? '#ef4444' : '#cbd5e1' }}">
                @foreach ($statusList as $st)
                    <option value="{{ $st }}" @selected(old('status', $kunjungan->status ?? 'Ditangani') === $st)>{{ $st }}</option>
                @endforeach
            </select>
            @error('status') <p class="mt-1 text-xs text-blue-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="sm:col-span-2">
        <label for="keluhan" class="block text-sm font-semibold text-slate-700 mb-1.5">Keluhan Siswa <span class="text-blue-600">*</span></label>
        <textarea id="keluhan" name="keluhan" rows="3" required placeholder="Jelaskan keluhan yang dialami siswa (misal: pusing, demam 38°C, luka lecet...)"
                  class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none @error('keluhan') ring-2 ring-red-500/20 @enderror">{{ old('keluhan', $kunjungan->keluhan ?? '') }}</textarea>
        @error('keluhan') <p class="mt-1 text-xs text-blue-600">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="tindakan" class="block text-sm font-semibold text-slate-700 mb-1.5">Tindakan Pertolongan Pertama</label>
        <input id="tindakan" name="tindakan" type="text" value="{{ old('tindakan', $kunjungan->tindakan ?? '') }}"
               placeholder="Contoh: Cek suhu tubuh, kompres hangat, istirahat 30 menit"
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none" @error('tindakan') style="border-color: #3b82f6" @enderror>
        @error('tindakan') <p class="mt-1 text-xs text-blue-600">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="catatan" class="block text-sm font-semibold text-slate-700 mb-1.5">Catatan Tambahan</label>
        <textarea id="catatan" name="catatan" rows="2" placeholder="Catatan tindak lanjut atau informasi untuk wali kelas/orang tua"
                  class="w-full rounded-xl border px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none" style="border-color: {{ $errors->has('catatan') ? '#3b82f6' : '#cbd5e1' }}">{{ old('catatan', $kunjungan->catatan ?? '') }}</textarea>
        @error('catatan') <p class="mt-1 text-xs text-blue-600">{{ $message }}</p> @enderror
    </div>
</div>
