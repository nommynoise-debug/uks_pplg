<?php

namespace App\Http\Controllers;

use App\Models\MedicineCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MedicineCategoryController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60', 'unique:medicine_categories,name'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Kategori tersebut sudah ada.',
            'name.max' => 'Nama kategori maksimal 60 karakter.',
        ]);

        $category = MedicineCategory::create([
            'name' => trim($validated['name']),
        ]);

        return response()->json([
            'id' => $category->id,
            'name' => $category->name,
            'message' => 'Kategori berhasil ditambahkan.',
        ], 201);
    }

    public function destroy(MedicineCategory $medicineCategory): JsonResponse
    {
        $name = $medicineCategory->name;
        $medicineCategory->delete();

        return response()->json([
            'name' => $name,
            'message' => 'Kategori berhasil dihapus.',
        ]);
    }
}
