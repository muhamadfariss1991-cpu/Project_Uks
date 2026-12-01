<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KunjunganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'siswa_id' => ['required', 'exists:siswas,id'],
            'obat_id' => ['required', 'exists:obats,id'],
            'tanggal_kunjungan' => ['required', 'date'],
            'keluhan' => ['required', 'string', 'min:3', 'max:1000'],
            'tindakan' => ['nullable', 'string', 'max:255'],
            'jumlah_obat' => ['required', 'integer', 'min:1', 'max:100'],
            'status' => ['required', Rule::in(['Ditangani', 'Istirahat di UKS', 'Pulang', 'Dirujuk'])],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'siswa_id.required' => 'Siswa yang berkunjung wajib dipilih.',
            'siswa_id.exists' => 'Data siswa tidak ditemukan.',
            'obat_id.required' => 'Obat atau perlengkapan P3K wajib dipilih.',
            'obat_id.exists' => 'Data obat tidak ditemukan.',
            'tanggal_kunjungan.required' => 'Waktu kunjungan wajib diisi.',
            'tanggal_kunjungan.date' => 'Format waktu kunjungan tidak valid.',
            'keluhan.required' => 'Keluhan siswa wajib diisi.',
            'keluhan.min' => 'Keluhan minimal 3 karakter.',
            'jumlah_obat.required' => 'Jumlah obat yang diberikan wajib diisi.',
            'jumlah_obat.integer' => 'Jumlah obat harus berupa angka.',
            'jumlah_obat.min' => 'Jumlah obat minimal 1.',
            'status.required' => 'Status penanganan wajib dipilih.',
            'status.in' => 'Status penanganan tidak valid.',
        ];
    }
}
