<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\MedicineCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MedicineController extends Controller
{
    public function index(Request $request): View
    {
        $query = Medicine::withCount(['visits']);

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        if ($stockStatus = $request->input('stock_status')) {
            if ($stockStatus === 'low') {
                $query->where('stock', '>', 0)
                    ->whereColumn('stock', '<=', 'min_stock');
            } elseif ($stockStatus === 'safe') {
                $query->whereColumn('stock', '>', 'min_stock');
            } elseif ($stockStatus === 'empty') {
                $query->where('stock', 0);
            }
        }

        $medicines = $query->orderBy('name')->paginate(10)->withQueryString();
        $medicineCategories = MedicineCategory::orderBy('name')->get();
        $categories = $medicineCategories->pluck('name')
            ->merge(Medicine::select('category')->distinct()->pluck('category'))
            ->unique()
            ->sort()
            ->values();

        return view('medicines.index', compact('medicines', 'categories', 'medicineCategories'));
    }

    public function create(Request $request): View
    {
        $returnTo = $this->captureReturnUrl($request, route('medicines.index'));
        $nextCode = ((int) Medicine::max('code')) + 1;
        $medicineCategories = MedicineCategory::orderBy('name')->get();

        return view('medicines.create', compact('returnTo', 'nextCode', 'medicineCategories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateMedicine($request);
        $validated['form'] = ucfirst($validated['unit']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('medicines', 'public');
        }

        Medicine::create($validated);

        return $this->redirectToOrigin($request, route('medicines.index'), 'Data obat berhasil ditambahkan.');
    }

    public function show(Medicine $medicine): View
    {
        $medicine->load(['visits.student']);

        return view('medicines.show', compact('medicine'));
    }

    public function edit(Request $request, Medicine $medicine): View
    {
        $returnTo = $this->captureReturnUrl($request, route('medicines.index'));
        $medicineCategories = MedicineCategory::orderBy('name')->get();

        return view('medicines.edit', compact('medicine', 'returnTo', 'medicineCategories'));
    }

    public function update(Request $request, Medicine $medicine): RedirectResponse
    {
        $validated = $this->validateMedicine($request, $medicine->code);
        $validated['form'] = ucfirst($validated['unit']);

        if ($request->hasFile('image')) {
            if ($medicine->image && Storage::disk('public')->exists($medicine->image)) {
                Storage::disk('public')->delete($medicine->image);
            }
            $validated['image'] = $request->file('image')->store('medicines', 'public');
        } elseif ($request->boolean('remove_image')) {
            if ($medicine->image && Storage::disk('public')->exists($medicine->image)) {
                Storage::disk('public')->delete($medicine->image);
            }
            $validated['image'] = null;
        } else {
            unset($validated['image']);
        }

        $medicine->update($validated);

        return $this->redirectToOrigin($request, route('medicines.index'), 'Data obat berhasil diperbarui.');
    }

    public function destroy(Request $request, Medicine $medicine): RedirectResponse
    {
        $showPath = parse_url(route('medicines.show', $medicine), PHP_URL_PATH);

        if ($medicine->image && Storage::disk('public')->exists($medicine->image)) {
            Storage::disk('public')->delete($medicine->image);
        }

        $medicine->delete();

        return $this->redirectToOrigin($request, route('medicines.index'), 'Data obat berhasil dihapus.', [$showPath], true);
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = array_filter((array) $request->input('ids', []), 'is_numeric');
        if (empty($ids)) {
            return back()->with('warning', 'Pilih minimal satu data obat terlebih dahulu.');
        }

        $medicines = Medicine::whereIn('code', $ids)->get();
        foreach ($medicines as $med) {
            if ($med->image && Storage::disk('public')->exists($med->image)) {
                Storage::disk('public')->delete($med->image);
            }
            $med->delete();
        }

        return $this->redirectToOrigin($request, route('medicines.index'), $medicines->count() . ' data obat berhasil dihapus.', [], true);
    }

    private function validateMedicine(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:60'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'min_stock' => ['required', 'integer', 'min:0', 'max:10000'],
            'unit' => ['required', 'string', 'max:30'],
            'expired_at' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'Nama obat wajib diisi.',
            'category.required' => 'Kategori obat wajib dipilih atau diisi.',
            'stock.required' => 'Stok obat wajib diisi.',
            'stock.min' => 'Stok tidak boleh bernilai negatif.',
            'min_stock.required' => 'Batas minimum stok wajib diisi.',
            'unit.required' => 'Satuan obat wajib diisi.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        
    }
}
