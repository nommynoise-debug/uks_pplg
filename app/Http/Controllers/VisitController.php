<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Student;
use App\Models\Visit;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VisitController extends Controller
{
    public function index(Request $request): View
    {
        $query = $this->filteredQuery($request);
        $visits = $query->latest('visited_at')->paginate(10)->withQueryString();

        $medicines = Medicine::orderBy('name')->get(['code', 'name']);

        return view('visits.index', compact('visits', 'medicines'));
    }

    public function create(Request $request): View
    {
        $students = Student::orderBy('class_name')->orderBy('name')->get();
        $medicines = Medicine::orderBy('name')->get();
        $returnTo = $this->captureReturnUrl($request, route('visits.index'));

        return view('visits.create', compact('students', 'medicines', 'returnTo'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateVisit($request);

        DB::transaction(function () use ($validated) {
            $qty = (int) ($validated['medicine_qty'] ?? 0);

            if (!empty($validated['medicine_id']) && $qty > 0) {
                $medicine = Medicine::lockForUpdate()->findOrFail($validated['medicine_id']);
                if ($medicine->stock < $qty) {
                    throw ValidationException::withMessages([
                        'medicine_qty' => "Stok {$medicine->name} tidak mencukupi (tersisa {$medicine->stock} {$medicine->unit}).",
                    ]);
                }
                $medicine->decrement('stock', $qty);
            } else {
                $validated['medicine_qty'] = 0;
            }

            Visit::create([
                'visit_code' => Visit::generateCode(),
                'student_id' => $validated['student_id'],
                'medicine_id' => $validated['medicine_id'] ?: null,
                'user_id' => Auth::id(),
                'visited_at' => $validated['visited_at'],
                'complaint' => $validated['complaint'],
                'diagnosis' => $validated['diagnosis'] ?? null,
                'action_taken' => $validated['action_taken'] ?? null,
                'medicine_qty' => $validated['medicine_qty'],
                'status' => $validated['status'],
            ]);
        });

        return $this->redirectToOrigin($request, route('visits.index'), 'Data kunjungan siswa berhasil dicatat dan stok obat telah disesuaikan.');
    }

    public function show(Visit $visit): View
    {
        $visit->load(['student', 'medicine', 'officer']);

        return view('visits.show', compact('visit'));
    }

    public function edit(Request $request, Visit $visit): View
    {
        $students = Student::orderBy('class_name')->orderBy('name')->get();
        $medicines = Medicine::orderBy('name')->get();
        $returnTo = $this->captureReturnUrl($request, route('visits.index'));

        return view('visits.edit', compact('visit', 'students', 'medicines', 'returnTo'));
    }

    public function update(Request $request, Visit $visit): RedirectResponse
    {
        $validated = $this->validateVisit($request);

        DB::transaction(function () use ($validated, $visit) {
            // Kembalikan stok lama terlebih dahulu
            if ($visit->medicine_id && $visit->medicine_qty > 0) {
                $oldMedicine = Medicine::lockForUpdate()->find($visit->medicine_id);
                if ($oldMedicine) {
                    $oldMedicine->increment('stock', $visit->medicine_qty);
                }
            }

            $newQty = (int) ($validated['medicine_qty'] ?? 0);
            if (!empty($validated['medicine_id']) && $newQty > 0) {
                $newMedicine = Medicine::lockForUpdate()->findOrFail($validated['medicine_id']);
                if ($newMedicine->stock < $newQty) {
                    throw ValidationException::withMessages([
                        'medicine_qty' => "Stok {$newMedicine->name} tidak mencukupi (tersisa {$newMedicine->stock} {$newMedicine->unit}).",
                    ]);
                }
                $newMedicine->decrement('stock', $newQty);
            } else {
                $newQty = 0;
            }

            $visit->update([
                'student_id' => $validated['student_id'],
                'medicine_id' => $validated['medicine_id'] ?: null,
                'visited_at' => $validated['visited_at'],
                'complaint' => $validated['complaint'],
                'diagnosis' => $validated['diagnosis'] ?? null,
                'action_taken' => $validated['action_taken'] ?? null,
                'medicine_qty' => $newQty,
                'status' => $validated['status'],
            ]);
        });

        return $this->redirectToOrigin($request, route('visits.index'), 'Data kunjungan siswa berhasil diperbarui.');
    }

    public function destroy(Request $request, Visit $visit): RedirectResponse
    {
        $showPath = parse_url(route('visits.show', $visit), PHP_URL_PATH);

        DB::transaction(function () use ($visit) {
            if ($visit->medicine_id && $visit->medicine_qty > 0) {
                $medicine = Medicine::lockForUpdate()->find($visit->medicine_id);
                if ($medicine) {
                    $medicine->increment('stock', $visit->medicine_qty);
                }
            }
            $visit->delete();
        });

        return $this->redirectToOrigin($request, route('visits.index'), 'Data kunjungan berhasil dihapus dan stok obat dikembalikan.', [$showPath], true);
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = array_filter((array) $request->input('ids', []), 'is_numeric');
        if (empty($ids)) {
            return back()->with('warning', 'Pilih minimal satu data kunjungan terlebih dahulu.');
        }

        $count = 0;
        DB::transaction(function () use ($ids, &$count) {
            $visits = Visit::whereIn('id', $ids)->get();
            foreach ($visits as $visit) {
                if ($visit->medicine_id && $visit->medicine_qty > 0) {
                    $medicine = Medicine::lockForUpdate()->find($visit->medicine_id);
                    if ($medicine) {
                        $medicine->increment('stock', $visit->medicine_qty);
                    }
                }
                $visit->delete();
                $count++;
            }
        });

        return $this->redirectToOrigin($request, route('visits.index'), "{$count} data kunjungan berhasil dihapus dan stok obat dikembalikan.", [], true);
    }

    public function exportPdf(Request $request)
    {
        $visits = $this->filteredQuery($request)->latest('visited_at')->get();

        $pdf = Pdf::loadView('visits.pdf', [
            'visits' => $visits,
            'filters' => $request->only(['search', 'student_id', 'medicine_id', 'status', 'date_from', 'date_to']),
            'generatedAt' => now(),
            'officer' => Auth::user(),
        ])->setPaper('a4', 'landscape');

        $filename = 'laporan-kunjungan-uks-' . now()->format('Ymd-His') . '.pdf';

        return $pdf->download($filename);
    }

    public function exportExcel(Request $request): StreamedResponse
    {
        $visits = $this->filteredQuery($request)->latest('visited_at')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Kunjungan UKS');

        // Judul Laporan
        $sheet->mergeCells('A1:J1');
        $sheet->setCellValue('A1', 'LAPORAN DATA KUNJUNGAN SISWA — UKATEL');
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => '1B4332']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(28);

        $sheet->mergeCells('A2:J2');
        $sheet->setCellValue('A2', 'Dicetak pada: ' . now()->format('d/m/Y H:i') . ' WIB | Petugas: ' . (Auth::user()->name ?? 'Admin UKS'));
        $sheet->getStyle('A2')->applyFromArray([
            'font' => ['italic' => true, 'size' => 10, 'color' => ['rgb' => '52796F']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        // Header Kolom
        $headers = [
            'No',
            'Waktu Kunjungan',
            'NIS',
            'Nama Siswa',
            'Kelas',
            'Keluhan',
            'Diagnosa',
            'Obat Diberikan',
            'Jumlah Obat',
            'Status',
        ];

        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '4', $header);
            $col++;
        }

        $sheet->getStyle('A4:J4')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2D6A4F']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'B7E4C7']]],
        ]);
        $sheet->getRowDimension(4)->setRowHeight(24);

        $rowNum = 5;
        foreach ($visits as $index => $visit) {
            $medicineQtyText = $visit->medicine
                ? trim($visit->medicine_qty . ' ' . $visit->medicine->unit)
                : '-';

            $sheet->setCellValue('A' . $rowNum, $index + 1);
            $sheet->setCellValue('B' . $rowNum, $visit->visited_at->format('d/m/Y H:i'));
            $sheet->setCellValue('C' . $rowNum, $visit->student->nis ?? '-');
            $sheet->setCellValue('D' . $rowNum, $visit->student->name ?? '-');
            $sheet->setCellValue('E' . $rowNum, $visit->student->class_name ?? '-');
            $sheet->setCellValue('F' . $rowNum, $visit->complaint);
            $sheet->setCellValue('G' . $rowNum, $visit->diagnosis ?? '-');
            $sheet->setCellValue('H' . $rowNum, $visit->medicine->name ?? 'Tanpa Obat');
            $sheet->setCellValue('I' . $rowNum, $medicineQtyText);
            $sheet->setCellValue('J' . $rowNum, $visit->status_label);

            if ($index % 2 === 1) {
                $sheet->getStyle("A{$rowNum}:J{$rowNum}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('F0FAF4');
            }

            $sheet->getStyle("A{$rowNum}:J{$rowNum}")->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D8F3DC']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_TOP, 'wrapText' => true],
            ]);
            $sheet->getStyle("A{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $rowNum++;
        }

        $widths = ['A' => 6, 'B' => 18, 'C' => 13, 'D' => 24, 'E' => 12, 'F' => 34, 'G' => 22, 'H' => 22, 'I' => 28, 'J' => 16];
        foreach ($widths as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }

        $filename = 'laporan-kunjungan-uks-' . now()->format('Ymd-His') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function filteredQuery(Request $request): Builder
    {
        $query = Visit::with(['student', 'medicine', 'officer']);

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('visit_code', 'like', "%{$search}%")
                    ->orWhere('complaint', 'like', "%{$search}%")
                    ->orWhere('diagnosis', 'like', "%{$search}%")
                    ->orWhere('action_taken', 'like', "%{$search}%")
                    ->orWhereHas('student', fn ($s) => $s->where('name', 'like', "%{$search}%")->orWhere('nis', 'like', "%{$search}%")->orWhere('class_name', 'like', "%{$search}%"))
                    ->orWhereHas('medicine', fn ($m) => $m->where('name', 'like', "%{$search}%"));
            });
        }

        if ($studentId = $request->input('student_id')) {
            $query->where('student_id', $studentId);
        }

        if ($medicineId = $request->input('medicine_id')) {
            $query->where('medicine_id', $medicineId);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('visited_at', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('visited_at', '<=', $dateTo);
        }

        return $query;
    }

    private function validateVisit(Request $request): array
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'visited_at' => ['required', 'date'],
            'complaint' => ['required', 'string', 'min:5', 'max:1000'],
            'diagnosis' => ['nullable', 'string', 'max:150'],
            'action_taken' => ['nullable', 'string', 'max:1000'],
            'medicine_id' => ['nullable', 'exists:medicines,code'],
            'medicine_qty' => ['nullable', 'integer', 'min:0', 'max:500'],
            'status' => ['required', 'in:dirawat,selesai,dirujuk'],
        ], [
            'student_id.required' => 'Siswa yang berkunjung wajib dipilih.',
            'visited_at.required' => 'Tanggal dan waktu kunjungan wajib diisi.',
            'complaint.required' => 'Keluhan siswa wajib diisi.',
            'complaint.min' => 'Keluhan minimal 5 karakter agar jelas.',
            'status.required' => 'Status kunjungan wajib dipilih.',
        ]);

        if (!empty($validated['medicine_id']) && empty($validated['medicine_qty'])) {
            $validated['medicine_qty'] = 1;
        }

        return $validated;
    }
}
