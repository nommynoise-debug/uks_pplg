<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Student::withCount('visits');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%")
                    ->orWhere('class_name', 'like', "%{$search}%")
                    ->orWhere('allergy_notes', 'like', "%{$search}%");
            });
        }

        if ($className = $request->input('class_name')) {
            $query->where('class_name', $className);
        }

        if ($gender = $request->input('gender')) {
            $query->where('gender', $gender);
        }

        $students = $query->orderBy('class_name')->orderBy('name')->paginate(10)->withQueryString();
        $classes = Student::select('class_name')->distinct()->orderBy('class_name')->pluck('class_name');

        return view('students.index', compact('students', 'classes'));
    }

    public function create(Request $request): View
    {
        $returnTo = $this->captureReturnUrl($request, route('students.index'));

        return view('students.create', compact('returnTo'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateStudent($request);
        Student::create($validated);

        return $this->redirectToOrigin($request, route('students.index'), 'Data siswa berhasil ditambahkan.');
    }

    public function show(Student $student): View
    {
        $student->load(['visits.medicine', 'visits.officer']);

        return view('students.show', compact('student'));
    }

    public function edit(Request $request, Student $student): View
    {
        $returnTo = $this->captureReturnUrl($request, route('students.index'));

        return view('students.edit', compact('student', 'returnTo'));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $validated = $this->validateStudent($request, $student->id);
        $student->update($validated);

        return $this->redirectToOrigin($request, route('students.index'), 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Request $request, Student $student): RedirectResponse
    {
        $showPath = parse_url(route('students.show', $student), PHP_URL_PATH);
        $student->delete();

        return $this->redirectToOrigin($request, route('students.index'), 'Data siswa berhasil dihapus.', [$showPath], true);
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = array_filter((array) $request->input('ids', []), 'is_numeric');
        if (empty($ids)) {
            return back()->with('warning', 'Pilih minimal satu data siswa terlebih dahulu.');
        }

        $count = Student::whereIn('id', $ids)->delete();

        return $this->redirectToOrigin($request, route('students.index'), "{$count} data siswa berhasil dihapus.", [], true);
    }

    private function validateStudent(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'nis' => ['required', 'string', 'max:30', Rule::unique('students', 'nis')->ignore($ignoreId)],
            'name' => ['required', 'string', 'max:120'],
            'class_name' => ['required', 'string', 'max:40'],
            'gender' => ['required', 'in:L,P'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'allergy_notes' => ['nullable', 'string', 'max:500'],
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'nis.unique' => 'NIS sudah terdaftar pada siswa lain.',
            'name.required' => 'Nama siswa wajib diisi.',
            'class_name.required' => 'Kelas wajib diisi.',
            'gender.required' => 'Jenis kelamin wajib dipilih.',
            'birth_date.before' => 'Tanggal lahir harus sebelum hari ini.',
        ]);
    }
}
