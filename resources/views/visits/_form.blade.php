@php
    $selectedStudentId = (string) old('student_id', $visit->student_id ?? request('student_id') ?? '');
    $selectedStudentObj = $students->firstWhere('id', (int) $selectedStudentId);
    $studentsPayload = $students->map(fn ($st) => [
        'id' => (string) $st->id,
        'nis' => $st->nis,
        'name' => $st->name,
        'class_name' => $st->class_name,
        'allergy' => $st->allergy_notes ?? '',
        'label' => "{$st->name} — {$st->class_name} (NIS {$st->nis})",
    ])->values();
@endphp

<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <div>
        <label for="studentSearchInput" class="mb-1.5 block text-xs font-bold text-sage-800">Siswa yang Berkunjung <span class="text-rose-500">*</span></label>
        <div class="student-ac-wrap" id="studentAcWrap">
            <input type="hidden" name="student_id" id="studentIdInput" value="{{ $selectedStudentId }}">
            <div class="relative">
                <input
                    type="text"
                    id="studentSearchInput"
                    value="{{ $selectedStudentObj ? $selectedStudentObj->name . ' — ' . $selectedStudentObj->class_name . ' (NIS ' . $selectedStudentObj->nis . ')' : '' }}"
                    autocomplete="off"
                    placeholder="Ketik nama siswa, NIS, atau kelas..."
                    class="form-input pr-9"
                    aria-autocomplete="list"
                    aria-controls="studentAcList"
                    aria-expanded="false"
                >
                <button type="button" id="studentClearBtn" title="Hapus pilihan" class="{{ $selectedStudentObj ? '' : 'hidden' }} absolute inset-y-0 right-2.5 flex items-center text-sage-500 hover:text-red-700">&times;</button>
            </div>
            <div id="studentAcList" class="student-ac-list hidden" role="listbox"></div>
        </div>
        <p id="allergyAlert" class="visit-allergy-alert mt-1.5 hidden border border-amber-200 bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-800"></p>
        @error('student_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1.5 block text-xs font-bold text-sage-800">Tanggal & Jam Kunjungan <span class="text-rose-500">*</span></label>
        <input type="datetime-local" name="visited_at"
               value="{{ old('visited_at', isset($visit->visited_at) ? $visit->visited_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
               required class="form-input">
        @error('visited_at') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="mb-1.5 block text-xs font-bold text-sage-800">Keluhan Siswa <span class="text-rose-500">*</span></label>
        <textarea name="complaint" rows="3" required placeholder="Tuliskan keluhan siswa secara jelas (contoh: pusing, demam ringan, nyeri perut, luka lecet)..." class="form-input">{{ old('complaint', $visit->complaint ?? '') }}</textarea>
        @error('complaint') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1.5 block text-xs font-bold text-sage-800">Diagnosa / Pemeriksaan Awal</label>
        <input type="text" name="diagnosis" value="{{ old('diagnosis', $visit->diagnosis ?? '') }}" placeholder="Contoh: Demam ringan, Maag, Luka abrasi" class="form-input">
        @error('diagnosis') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1.5 block text-xs font-bold text-sage-800">Status Kunjungan <span class="text-rose-500">*</span></label>
        <select name="status" required class="form-input">
            <option value="selesai" @selected(old('status', $visit->status ?? 'selesai') === 'selesai')>Selesai (Kembali ke Kelas)</option>
            <option value="dirawat" @selected(old('status', $visit->status ?? '') === 'dirawat')>Istirahat di Ruang UKS</option>
            <option value="dirujuk" @selected(old('status', $visit->status ?? '') === 'dirujuk')>Dirujuk / Dipulangkan</option>
        </select>
        @error('status') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="mb-1.5 block text-xs font-bold text-sage-800">Tindakan UKS</label>
        <textarea name="action_taken" rows="2" placeholder="Contoh: Kompres hangat, istirahat 30 menit, bersihkan luka dengan antiseptik..." class="form-input">{{ old('action_taken', $visit->action_taken ?? '') }}</textarea>
        @error('action_taken') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <!-- Pemberian Obat -->
    <div class="rounded-2xl border border-sage-200 bg-sage-50/70 p-4 md:col-span-2">
        <h4 class="mb-3 text-xs font-extrabold tracking-wide text-sage-800 uppercase">Pemberian Obat (Opsional)</h4>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
            <div class="md:col-span-8">
                <label class="mb-1.5 block text-xs font-bold text-sage-800">Obat yang Diberikan</label>
                <select name="medicine_id" id="medicineSelect" class="form-input">
                    <option value="">-- Tanpa Pemberian Obat --</option>
                    @foreach ($medicines as $med)
                        <option value="{{ $med->code }}"
                                data-stock="{{ $med->stock }}"
                                data-unit="{{ $med->unit }}"
                                @selected((string) old('medicine_id', $visit->medicine_id ?? '') === (string) $med->code)>
                            {{ $med->name }} (Stok: {{ $med->stock }} {{ $med->unit }})
                        </option>
                    @endforeach
                </select>
                @error('medicine_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-4">
                <label class="mb-1.5 block text-xs font-bold text-sage-800">Jumlah</label>
                <input type="number" name="medicine_qty" id="medicineQty" min="0" value="{{ old('medicine_qty', $visit->medicine_qty ?? 1) }}" class="form-input">
                @error('medicine_qty') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>
</div>

<input type="hidden" name="return_to" value="{{ old('return_to', $returnTo ?? route('visits.index')) }}">
<div class="mt-6 flex items-center justify-end gap-3 border-t border-sage-100 pt-5">
    <a href="{{ old('return_to', $returnTo ?? route('visits.index')) }}" class="btn-soft">Batal</a>
    <button type="submit" class="btn-primary">Simpan Data Kunjungan</button>
</div>

@push('scripts')
<script>
    const studentsData = @json($studentsPayload);
    const studentWrap = document.getElementById('studentAcWrap');
    const studentSearchInput = document.getElementById('studentSearchInput');
    const studentIdInput = document.getElementById('studentIdInput');
    const studentAcList = document.getElementById('studentAcList');
    const studentClearBtn = document.getElementById('studentClearBtn');
    const allergyAlert = document.getElementById('allergyAlert');
    const medicineSelect = document.getElementById('medicineSelect');
    const medicineQty = document.getElementById('medicineQty');

    let activeIndex = -1;
    let currentMatches = [];

    function updateAllergyAlert(allergyText) {
        const allergy = (allergyText || '').trim();
        if (allergy) {
            allergyAlert.textContent = 'Perhatian Alergi / Catatan Medis Siswa: ' + allergy;
            allergyAlert.classList.remove('hidden');
        } else {
            allergyAlert.classList.add('hidden');
        }
    }

    function selectStudent(st) {
        studentIdInput.value = st.id;
        studentSearchInput.value = st.label;
        studentClearBtn.classList.remove('hidden');
        updateAllergyAlert(st.allergy);
        closeStudentList();
    }

    function closeStudentList() {
        studentAcList.classList.add('hidden');
        studentSearchInput.setAttribute('aria-expanded', 'false');
        activeIndex = -1;
    }

    function renderStudentMatches(query) {
        const q = (query || '').trim().toLowerCase();
        currentMatches = q
            ? studentsData.filter(function (st) {
                return st.name.toLowerCase().includes(q)
                    || st.nis.toLowerCase().includes(q)
                    || st.class_name.toLowerCase().includes(q);
            })
            : studentsData.slice(0, 12);

        studentAcList.innerHTML = '';
        activeIndex = -1;

        if (!currentMatches.length) {
            const empty = document.createElement('div');
            empty.className = 'student-ac-empty';
            empty.textContent = 'Siswa tidak ditemukan. Coba ketik nama atau NIS lain.';
            studentAcList.appendChild(empty);
        } else {
            currentMatches.forEach(function (st, idx) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'student-ac-item';
                btn.setAttribute('role', 'option');
                btn.innerHTML =
                    '<div class="min-w-0">' +
                        '<p class="truncate text-xs font-semibold text-sage-900">' + st.name + '</p>' +
                        '<p class="font-mono text-[11px] text-sage-500">NIS ' + st.nis + (st.allergy ? ' &bull; Ada catatan alergi' : '') + '</p>' +
                    '</div>' +
                    '<span class="shrink-0 rounded bg-sage-100 px-2 py-0.5 text-[11px] font-semibold text-sage-800">' + st.class_name + '</span>';

                btn.addEventListener('mousedown', function (e) {
                    e.preventDefault();
                    selectStudent(st);
                });

                studentAcList.appendChild(btn);
            });
        }

        studentAcList.classList.remove('hidden');
        studentSearchInput.setAttribute('aria-expanded', 'true');
    }

    function highlightActiveOption() {
        const items = studentAcList.querySelectorAll('.student-ac-item');
        items.forEach(function (el, idx) {
            el.classList.toggle('is-active', idx === activeIndex);
            if (idx === activeIndex) {
                el.scrollIntoView({ block: 'nearest' });
            }
        });
    }

    if (studentSearchInput) {
        // Sinkronkan alert alergi saat halaman edit/old dibuka
        const initialStudent = studentsData.find(function (s) { return s.id === studentIdInput.value; });
        if (initialStudent) {
            updateAllergyAlert(initialStudent.allergy);
        }

        studentSearchInput.addEventListener('focus', function () {
            renderStudentMatches(studentSearchInput.value);
        });

        studentSearchInput.addEventListener('input', function () {
            studentIdInput.value = '';
            updateAllergyAlert('');
            studentClearBtn.classList.toggle('hidden', !studentSearchInput.value);
            renderStudentMatches(studentSearchInput.value);
        });

        studentSearchInput.addEventListener('keydown', function (e) {
            if (studentAcList.classList.contains('hidden')) return;
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                if (currentMatches.length) {
                    activeIndex = (activeIndex + 1) % currentMatches.length;
                    highlightActiveOption();
                }
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (currentMatches.length) {
                    activeIndex = (activeIndex - 1 + currentMatches.length) % currentMatches.length;
                    highlightActiveOption();
                }
            } else if (e.key === 'Enter') {
                if (activeIndex >= 0 && currentMatches[activeIndex]) {
                    e.preventDefault();
                    selectStudent(currentMatches[activeIndex]);
                } else if (currentMatches.length === 1) {
                    e.preventDefault();
                    selectStudent(currentMatches[0]);
                }
            } else if (e.key === 'Escape') {
                closeStudentList();
            }
        });

        studentClearBtn.addEventListener('click', function () {
            studentIdInput.value = '';
            studentSearchInput.value = '';
            studentClearBtn.classList.add('hidden');
            updateAllergyAlert('');
            studentSearchInput.focus();
            renderStudentMatches('');
        });

        document.addEventListener('click', function (e) {
            if (studentWrap && !studentWrap.contains(e.target)) {
                closeStudentList();
            }
        });
    }

    if (medicineSelect) {
        medicineSelect.addEventListener('change', function () {
            if (!medicineSelect.value) {
                medicineQty.value = 0;
            } else if (parseInt(medicineQty.value || '0', 10) < 1) {
                medicineQty.value = 1;
            }
        });
    }
</script>
@endpush
