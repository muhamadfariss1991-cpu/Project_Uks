<?php

namespace App\Http\Controllers;

use App\Http\Requests\KunjunganRequest;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KunjunganController extends Controller
{
    /**
     * Build shared filtered query for index, PDF export, and Excel export.
     */
    private function filteredQuery(Request $request): Builder
    {
        $query = Kunjungan::with(['siswa', 'obat', 'petugas']);

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('keluhan', 'like', "%{$search}%")
                    ->orWhere('tindakan', 'like', "%{$search}%")
                    ->orWhereHas('siswa', function (Builder $sq) use ($search) {
                        $sq->where('nama', 'like', "%{$search}%")
                            ->orWhere('nis', 'like', "%{$search}%")
                            ->orWhere('kelas', 'like', "%{$search}%");
                    })
                    ->orWhereHas('obat', function (Builder $oq) use ($search) {
                        $oq->where('nama_obat', 'like', "%{$search}%")
                            ->orWhere('kode_obat', 'like', "%{$search}%");
                    });
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($obatId = $request->input('obat_id')) {
            $query->where('obat_id', $obatId);
        }

        if ($dari = $request->input('tanggal_dari')) {
            $query->whereDate('tanggal_kunjungan', '>=', $dari);
        }

        if ($sampai = $request->input('tanggal_sampai')) {
            $query->whereDate('tanggal_kunjungan', '<=', $sampai);
        }

        return $query->latest('tanggal_kunjungan');
    }

    public function index(Request $request): View
    {
        $kunjungans = $this->filteredQuery($request)->paginate(10)->withQueryString();
        $obatList = Obat::orderBy('nama_obat')->get(['id', 'nama_obat', 'satuan']);
        $statusList = Kunjungan::STATUS_LIST;

        return view('kunjungans.index', compact('kunjungans', 'obatList', 'statusList'));
    }

    public function create(): View
    {
        $siswas = Siswa::orderBy('nama')->get();
        $obats = Obat::orderBy('nama_obat')->get();
        $statusList = Kunjungan::STATUS_LIST;

        return view('kunjungans.create', compact('siswas', 'obats', 'statusList'));
    }

    public function store(KunjunganRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {
            $obat = Obat::lockForUpdate()->findOrFail($data['obat_id']);

            if ($obat->stok < $data['jumlah_obat']) {
                throw ValidationException::withMessages([
                    'jumlah_obat' => "Stok obat {$obat->nama_obat} tidak mencukupi (tersedia: {$obat->stok} {$obat->satuan}).",
                ]);
            }

            $obat->decrement('stok', $data['jumlah_obat']);

            Kunjungan::create([
                ...$data,
            ]);
        });

        return redirect()->route('kunjungans.index')
            ->with('success', 'Data kunjungan UKS berhasil dicatat dan stok obat diperbarui.');
    }

    public function show(Kunjungan $kunjungan): View
    {
        $kunjungan->load(['siswa', 'obat', 'petugas']);

        return view('kunjungans.show', compact('kunjungan'));
    }

    public function edit(Kunjungan $kunjungan): View
    {
        $siswas = Siswa::orderBy('nama')->get();
        $obats = Obat::orderBy('nama_obat')->get();
        $statusList = Kunjungan::STATUS_LIST;

        return view('kunjungans.edit', compact('kunjungan', 'siswas', 'obats', 'statusList'));
    }

    public function update(KunjunganRequest $request, Kunjungan $kunjungan): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $kunjungan) {
            // Kembalikan stok obat sebelumnya terlebih dahulu
            $oldObat = Obat::lockForUpdate()->find($kunjungan->obat_id);
            if ($oldObat) {
                $oldObat->increment('stok', $kunjungan->jumlah_obat);
            }

            $newObat = Obat::lockForUpdate()->findOrFail($data['obat_id']);
            if ($newObat->stok < $data['jumlah_obat']) {
                throw ValidationException::withMessages([
                    'jumlah_obat' => "Stok obat {$newObat->nama_obat} tidak mencukupi (tersedia: {$newObat->stok} {$newObat->satuan}).",
                ]);
            }

            $newObat->decrement('stok', $data['jumlah_obat']);
            $kunjungan->update($data);
        });

        return redirect()->route('kunjungans.index')
            ->with('success', 'Data kunjungan UKS berhasil diperbarui.');
    }

    public function destroy(Kunjungan $kunjungan): RedirectResponse
    {
        DB::transaction(function () use ($kunjungan) {
            $obat = Obat::lockForUpdate()->find($kunjungan->obat_id);
            if ($obat) {
                $obat->increment('stok', $kunjungan->jumlah_obat);
            }

            $kunjungan->delete();
        });

        return redirect()->route('kunjungans.index')
            ->with('success', 'Data kunjungan berhasil dihapus dan stok obat dikembalikan.');
    }

    public function exportPdf(Request $request)
    {
        $kunjungans = $this->filteredQuery($request)->get();
        $filters = $request->only(['q', 'status', 'obat_id', 'tanggal_dari', 'tanggal_sampai']);

        $pdf = Pdf::loadView('kunjungans.pdf', compact('kunjungans', 'filters'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-kunjungan-uks-'.now()->format('Ymd-His').'.pdf');
    }

    public function exportExcel(Request $request): StreamedResponse
    {
        $kunjungans = $this->filteredQuery($request)->get();

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Kunjungan UKS');

        // Judul Laporan
        $sheet->mergeCells('A1:I1');
        $sheet->setCellValue('A1', 'LAPORAN RIWAYAT KUNJUNGAN & PEMBERIAN OBAT UKS');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:I2');
        $sheet->setCellValue('A2', 'Dicetak pada: '.now()->format('d/m/Y H:i').' WITA');
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Header Tabel
        $headers = [
            'A4' => 'No',
            'B4' => 'Tanggal & Waktu',
            'C4' => 'NIS',
            'D4' => 'Nama Siswa',
            'E4' => 'Kelas',
            'F4' => 'Keluhan',
            'G4' => 'Obat Diberikan',
            'H4' => 'Jumlah',
            'I4' => 'Status',
        ];

        foreach ($headers as $cell => $text) {
            $sheet->setCellValue($cell, $text);
        }

        $sheet->getStyle('A4:I4')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'B91C1C'],
            ],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(4)->setRowHeight(24);

        $row = 5;
        foreach ($kunjungans as $index => $kunjungan) {
            $sheet->setCellValue("A{$row}", $index + 1);
            $sheet->setCellValue("B{$row}", $kunjungan->tanggal_kunjungan->format('d/m/Y H:i'));
            $sheet->setCellValue("C{$row}", $kunjungan->siswa?->nis ?? '-');
            $sheet->setCellValue("D{$row}", $kunjungan->siswa?->nama ?? '-');
            $sheet->setCellValue("E{$row}", $kunjungan->siswa?->kelas ?? '-');
            $sheet->setCellValue("F{$row}", $kunjungan->keluhan);
            $sheet->setCellValue("G{$row}", $kunjungan->obat?->nama_obat ?? '-');
            $sheet->setCellValue("H{$row}", $kunjungan->jumlah_obat.' '.($kunjungan->obat?->satuan ?? ''));
            $sheet->setCellValue("I{$row}", $kunjungan->status);
            $row++;
        }

        $lastRow = max(4, $row - 1);
        $sheet->getStyle("A4:I{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CBD5E1'],
                ],
            ],
        ]);

        foreach (range('A', 'I') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $fileName = 'laporan-kunjungan-uks-'.now()->format('Ymd-His').'.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
