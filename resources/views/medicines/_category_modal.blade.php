<!-- Modal Kelola Kategori Obat -->
<div id="categoryModal" class="bulk-modal-backdrop hidden" role="dialog" aria-modal="true" aria-labelledby="catModalTitle">
    <div class="bulk-modal-card" style="max-width: 480px;">
        <div class="flex items-center justify-between border-b border-sage-200 px-5 py-3.5">
            <h3 id="catModalTitle" class="font-display text-lg font-semibold text-sage-900">Kelola Kategori Obat</h3>
            <button type="button" id="catModalClose" aria-label="Tutup modal" class="rounded-md border border-sage-200 px-2.5 py-1 text-sm font-semibold text-sage-700 hover:bg-sage-50">&times;</button>
        </div>

        <div class="p-5">
            <!-- Form Tambah Kategori -->
            <div class="flex gap-2">
                <input type="text" id="newCategoryInput" maxlength="60" placeholder="Nama kategori baru (mis. Obat Mata)" class="form-input flex-1 text-sm">
                <button type="button" id="addCategoryBtn" class="btn-primary shrink-0 px-3.5 text-xs">+ Tambah</button>
            </div>
            <p id="catFeedback" class="mt-2 hidden text-xs font-medium"></p>

            <!-- Daftar Kategori -->
            <div id="categoryList" class="mt-4 max-h-64 divide-y divide-sage-200 overflow-y-auto rounded-lg border border-sage-200 bg-white">
                @forelse ($medicineCategories as $cat)
                    <div class="flex items-center justify-between px-3.5 py-2.5 text-sm" data-cat-row="{{ $cat->id }}">
                        <span class="font-medium text-sage-900">{{ $cat->name }}</span>
                        <button type="button"
                                class="cat-delete-btn rounded-md border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 hover:bg-red-100"
                                data-id="{{ $cat->id }}"
                                data-name="{{ $cat->name }}">
                            Hapus
                        </button>
                    </div>
                @empty
                    <p id="catEmptyRow" class="px-4 py-6 text-center text-xs text-sage-500">Belum ada kategori obat.</p>
                @endforelse
            </div>
        </div>

        <div class="flex justify-end border-t border-sage-200 bg-sage-50 px-5 py-3">
            <button type="button" id="catModalDone" class="btn-soft text-xs">Selesai</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const modal = document.getElementById('categoryModal');
        if (!modal) return;

        const openBtns = document.querySelectorAll('[data-open-category-modal]');
        const closeBtn = document.getElementById('catModalClose');
        const doneBtn = document.getElementById('catModalDone');
        const input = document.getElementById('newCategoryInput');
        const addBtn = document.getElementById('addCategoryBtn');
        const list = document.getElementById('categoryList');
        const feedback = document.getElementById('catFeedback');
        const categorySelect = document.getElementById('medicineCategorySelect');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        const storeUrl = @json(route('medicine-categories.store'));
        const destroyBaseUrl = @json(url('/medicine-categories'));

        function showFeedback(message, isError) {
            feedback.textContent = message;
            feedback.className = 'mt-2 text-xs font-medium ' + (isError ? 'text-red-700' : 'text-emerald-700');
            feedback.classList.remove('hidden');
            setTimeout(function () {
                feedback.classList.add('hidden');
            }, 2200);
        }

        function openModal() {
            modal.classList.remove('hidden');
            setTimeout(function () { input.focus(); }, 40);
        }

        function closeModal() {
            modal.classList.add('hidden');
        }

        function syncSelectAdd(name) {
            if (!categorySelect) return;
            const exists = Array.from(categorySelect.options).some(function (o) { return o.value === name; });
            if (!exists) {
                const opt = document.createElement('option');
                opt.value = name;
                opt.textContent = name;
                categorySelect.appendChild(opt);
            }
            categorySelect.value = name;
        }

        function syncSelectRemove(name) {
            if (!categorySelect) return;
            Array.from(categorySelect.options).forEach(function (o) {
                if (o.value === name) o.remove();
            });
        }

        function createRow(id, name) {
            const row = document.createElement('div');
            row.className = 'flex items-center justify-between px-3.5 py-2.5 text-sm';
            row.setAttribute('data-cat-row', String(id));

            const label = document.createElement('span');
            label.className = 'font-medium text-sage-900';
            label.textContent = name;

            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.className = 'cat-delete-btn rounded-md border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 hover:bg-red-100';
            delBtn.dataset.id = String(id);
            delBtn.dataset.name = name;
            delBtn.textContent = 'Hapus';
            attachDeleteHandler(delBtn);

            row.appendChild(label);
            row.appendChild(delBtn);
            return row;
        }

        async function handleAdd() {
            const name = input.value.trim();
            if (!name) {
                showFeedback('Masukkan nama kategori terlebih dahulu.', true);
                input.focus();
                return;
            }

            addBtn.disabled = true;
            try {
                const res = await fetch(storeUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ name: name }),
                });
                const data = await res.json();
                if (!res.ok) {
                    const msg = data.errors?.name?.[0] || data.message || 'Gagal menambahkan kategori.';
                    showFeedback(msg, true);
                    return;
                }

                const emptyRow = document.getElementById('catEmptyRow');
                if (emptyRow) emptyRow.remove();

                list.appendChild(createRow(data.id, data.name));
                syncSelectAdd(data.name);
                input.value = '';
                showFeedback(data.message || 'Kategori ditambahkan.', false);
            } catch (err) {
                showFeedback('Terjadi kesalahan jaringan. Coba lagi.', true);
            } finally {
                addBtn.disabled = false;
            }
        }

        function attachDeleteHandler(btn) {
            btn.addEventListener('click', async function () {
                const id = btn.dataset.id;
                const name = btn.dataset.name;
                if (!confirm('Hapus kategori "' + name + '"?')) return;

                btn.disabled = true;
                try {
                    const res = await fetch(destroyBaseUrl + '/' + id, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        showFeedback(data.message || 'Gagal menghapus kategori.', true);
                        btn.disabled = false;
                        return;
                    }

                    const row = list.querySelector('[data-cat-row="' + id + '"]');
                    if (row) row.remove();
                    syncSelectRemove(name);
                    showFeedback(data.message || 'Kategori dihapus.', false);
                } catch (err) {
                    showFeedback('Terjadi kesalahan jaringan. Coba lagi.', true);
                    btn.disabled = false;
                }
            });
        }

        openBtns.forEach(function (b) { b.addEventListener('click', openModal); });
        closeBtn.addEventListener('click', closeModal);
        doneBtn.addEventListener('click', closeModal);
        addBtn.addEventListener('click', handleAdd);
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                handleAdd();
            }
        });

        list.querySelectorAll('.cat-delete-btn').forEach(attachDeleteHandler);

        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
        });
    })();
</script>
@endpush
