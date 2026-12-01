<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\MedicineCategory;
use App\Models\Student;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentPortalController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('student_portal_id')) {
            return redirect()->route('student.dashboard');
        }

        return view('student_portal.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'nis' => ['required', 'string', 'max:50'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'nis.required' => 'NIS wajib diisi sebagai kata sandi.',
            'nis.max' => 'Kata sandi (NIS) maksimal 50 karakter.',
        ]);

        $inputName = mb_strtolower(trim($validated['name']));
        $inputNis = trim($validated['nis']);

        $student = Student::where('nis', $inputNis)
            ->whereRaw('LOWER(TRIM(name)) = ?', [$inputName])
            ->first();

        if (!$student) {
            return back()
                ->withErrors(['name' => 'Nama siswa atau NIS tidak cocok. Pastikan sesuai data sekolah.'])
                ->onlyInput('name');
        }

        $request->session()->regenerate();
        $request->session()->put('student_portal_id', $student->id);

        return redirect()->route('student.dashboard')
            ->with('success', 'Halo, ' . $student->name . '!');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('student_portal_id');
        $request->session()->regenerateToken();

        return redirect()->route('student.login')
            ->with('success', 'Anda berhasil keluar dari Portal Siswa.');
    }

    public function dashboard(Request $request): View
    {
        $student = $this->currentStudent($request);
        $visits = Visit::with(['medicine'])
            ->where('student_id', $student->id)
            ->latest('visited_at')
            ->paginate(8);

        return view('student_portal.dashboard', compact('student', 'visits'));
    }

    public function storeVisit(Request $request): RedirectResponse
    {
        $student = $this->currentStudent($request);

        $validated = $request->validate([
            'complaint' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'complaint.required' => 'Keluhan wajib diisi.',
            'complaint.min' => 'Tuliskan keluhan minimal 5 karakter agar petugas mudah membantu.',
        ]);

        Visit::create([
            'visit_code' => Visit::generateCode(),
            'student_id' => $student->id,
            'visited_at' => now(),
            'complaint' => trim($validated['complaint']),
            'status' => 'dirawat',
            'medicine_qty' => 0,
        ]);

        return redirect()->route('student.dashboard')
            ->with('success', 'Pendaftaran sakit terkirim. Silakan menuju ruang UKS.');
    }

    public function medicines(Request $request): View
    {
        $student = $this->currentStudent($request);
        $query = Medicine::query();

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        $medicines = $query->orderBy('name')->paginate(9)->withQueryString();
        $categories = MedicineCategory::orderBy('name')->pluck('name')
            ->merge(Medicine::select('category')->distinct()->pluck('category'))
            ->unique()
            ->sort()
            ->values();

        return view('student_portal.medicines', compact('student', 'medicines', 'categories'));
    }

    private function currentStudent(Request $request): Student
    {
        return Student::findOrFail($request->session()->get('student_portal_id'));
    }
}
