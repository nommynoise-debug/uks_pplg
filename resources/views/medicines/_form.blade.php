@php
    $selectedCategory = old('category', $medicine->category ?? '');
    $categoryList = isset($medicineCategories)
        ? $medicineCategories->pluck('name')->all()
        : [];
    if ($selectedCategory && !in_array($selectedCategory, $categoryList, true)) {
        $categoryList[] = $selectedCategory;
    }

    $selectedUnit = old('unit', $medicine->unit ?? 'tablet');
    $unitOptions = [
        'tablet' => 'Tablet',
        'kapsul' => 'Kapsul',
        'bubuk' => 'Bubuk',
        'botol' => 'Botol',
        'sachet' => 'Sachet',
        'lembar' => 'Lembar',
        'tube' => 'Tube',
    ];
    if ($selectedUnit && !array_key_exists($selectedUnit, $unitOptions)) {
        $unitOptions[$selectedUnit] = ucfirst($selectedUnit);
    }
@endphp

<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label class="mb-1.5 block text-xs font-bold text-sage-800">Nama Obat <span class="text-rose-500">*</span></label>
        <input type="text" name="name" value="{{ old('name', $medicine->name ?? '') }}" required placeholder="Contoh: Paracetamol 500 mg" class="form-input">
        @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <div class="mb-1.5 flex items-center justify-between">
            <label for="medicineCategorySelect" class="block text-xs font-bold text-sage-800">Kategori <span class="text-rose-500">*</span></label>
            <button type="button" data-open-category-modal class="text-xs font-semibold text-sage-600 hover:underline">+ Kelola Kategori</button>
        </div>
        <select name="category" id="medicineCategorySelect" required class="form-input">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categoryList as $cat)
                <option value="{{ $cat }}" @selected($selectedCategory === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        @error('category') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-3 gap-3 md:col-span-2">
        <div>
            <label class="mb-1.5 block text-xs font-bold text-sage-800">Stok Tersedia <span class="text-rose-500">*</span></label>
            <input type="number" name="stock" min="0" value="{{ old('stock', $medicine->stock ?? 0) }}" required class="form-input">
            @error('stock') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1.5 block text-xs font-bold text-sage-800">Batas Minimum <span class="text-rose-500">*</span></label>
            <input type="number" name="min_stock" min="0" value="{{ old('min_stock', $medicine->min_stock ?? 10) }}" required class="form-input">
            @error('min_stock') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1.5 block text-xs font-bold text-sage-800">Satuan <span class="text-rose-500">*</span></label>
            <select name="unit" required class="form-input">
                <option value="">-- Pilih Satuan --</option>
                @foreach ($unitOptions as $val => $label)
                    <option value="{{ $val }}" @selected($selectedUnit === $val)>{{ $label }}</option>
                @endforeach
            </select>
            @error('unit') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label class="mb-1.5 block text-xs font-bold text-sage-800">Tanggal Kadaluarsa</label>
        <input type="date" name="expired_at" value="{{ old('expired_at', isset($medicine->expired_at) ? $medicine->expired_at->format('Y-m-d') : '') }}" class="form-input">
        @error('expired_at') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1.5 block text-xs font-bold text-sage-800">Upload Gambar Obat (JPG/PNG/WEBP, maks 2MB)</label>
        <input type="file" name="image" id="imageInput" accept="image/jpeg,image/png,image/webp" class="form-input file:mr-3 file:rounded-lg file:border-0 file:bg-sage-100 file:px-3 file:py-1 file:text-xs file:font-bold file:text-sage-800 hover:file:bg-sage-200">
        @error('image') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror

        <div class="mt-3 flex items-center gap-4">
            <img id="imagePreview"
                 src="{{ isset($medicine) && $medicine->image_url ? $medicine->image_url : '' }}"
                 alt="Preview Obat"
                 class="{{ isset($medicine) && $medicine->image_url ? '' : 'hidden' }} h-20 w-20 rounded-2xl border border-sage-200 object-cover shadow-xs">
            @if (isset($medicine) && $medicine->image_url)
                <label class="inline-flex items-center gap-2 text-xs font-semibold text-rose-600">
                    <input type="checkbox" name="remove_image" value="1" class="rounded border-rose-300 text-rose-600">
                    <span>Hapus gambar saat ini</span>
                </label>
            @endif
        </div>
    </div>

    <div class="md:col-span-2">
        <label class="mb-1.5 block text-xs font-bold text-sage-800">Kegunaan / Indikasi Obat</label>
        <textarea name="description" rows="3" placeholder="Jelaskan kegunaan atau indikasi obat untuk panduan petugas UKS..." class="form-input">{{ old('description', $medicine->description ?? '') }}</textarea>
        @error('description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>
</div>

<input type="hidden" name="return_to" value="{{ old('return_to', $returnTo ?? route('medicines.index')) }}">
<div class="mt-6 flex items-center justify-end gap-3 border-t border-sage-100 pt-5">
    <a href="{{ old('return_to', $returnTo ?? route('medicines.index')) }}" class="btn-soft">Batal</a>
    <button type="submit" class="btn-primary">Simpan Data Obat</button>
</div>

@push('scripts')
<script>
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');
    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (ev) {
                    imagePreview.src = ev.target.result;
                    imagePreview.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        });
    }
</script>
@endpush
