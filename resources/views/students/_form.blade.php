<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <div>
        <label class="mb-1.5 block text-xs font-bold text-sage-800">NIS <span class="text-rose-500">*</span></label>
        <input type="text" name="nis" value="{{ old('nis', $student->nis ?? '') }}" required placeholder="Contoh: 2024015" class="form-input">
        @error('nis') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1.5 block text-xs font-bold text-sage-800">Nama Lengkap Siswa <span class="text-rose-500">*</span></label>
        <input type="text" name="name" value="{{ old('name', $student->name ?? '') }}" required placeholder="Nama lengkap siswa" class="form-input">
        @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1.5 block text-xs font-bold text-sage-800">Kelas <span class="text-rose-500">*</span></label>
        <input type="text" name="class_name" value="{{ old('class_name', $student->class_name ?? '') }}" required placeholder="Contoh: X IPA 1" class="form-input">
        @error('class_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1.5 block text-xs font-bold text-sage-800">Jenis Kelamin <span class="text-rose-500">*</span></label>
        <select name="gender" required class="form-input">
            <option value="">-- Pilih Jenis Kelamin --</option>
            <option value="L" @selected(old('gender', $student->gender ?? '') === 'L')>Laki-laki</option>
            <option value="P" @selected(old('gender', $student->gender ?? '') === 'P')>Perempuan</option>
        </select>
        @error('gender') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1.5 block text-xs font-bold text-sage-800">Tanggal Lahir</label>
        <input type="date" name="birth_date" value="{{ old('birth_date', isset($student->birth_date) ? $student->birth_date->format('Y-m-d') : '') }}" class="form-input">
        @error('birth_date') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="mb-1.5 block text-xs font-bold text-sage-800">Riwayat Alergi / Catatan Medis</label>
        <textarea name="allergy_notes" rows="3" placeholder="Contoh: Alergi obat sulfa, riwayat maag, asma ringan (kosongkan jika tidak ada)" class="form-input">{{ old('allergy_notes', $student->allergy_notes ?? '') }}</textarea>
        @error('allergy_notes') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>
</div>

<input type="hidden" name="return_to" value="{{ old('return_to', $returnTo ?? route('students.index')) }}">
<div class="mt-6 flex items-center justify-end gap-3 border-t border-sage-100 pt-5">
    <a href="{{ old('return_to', $returnTo ?? route('students.index')) }}" class="btn-soft">Batal</a>
    <button type="submit" class="btn-primary">Simpan Data Siswa</button>
</div>
