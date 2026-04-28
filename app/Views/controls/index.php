<?php $this->extend('layout/main'); ?>
<?php $this->section('content'); ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-semibold mb-1">
            <i class="bi bi-hdd-stack me-2 text-danger"></i>Manajemen Control
        </h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active">Control</li>
            </ol>
        </nav>
    </div>
    <button class="btn btn-danger btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalControls">
        <i class="bi bi-plus-lg me-1"></i> Tambah Control
    </button>
</div>

<!-- Alert flash message -->
<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
        <i class="bi bi-check-circle me-1"></i> <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show py-2 small" role="alert">
        <i class="bi bi-exclamation-circle me-1"></i> <?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-primary bg-opacity-10 p-3">
                    <i class="bi bi-hdd-stack fs-4 text-primary"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Control</div>
                    <div class="fw-bold fs-5"><?= count($controls) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-success bg-opacity-10 p-3">
                    <i class="bi bi-box-seam fs-4 text-success"></i>
                </div>
                <div>
                    <div class="text-muted small">Technical</div>
                    <div class="fw-bold fs-5">
                        <?= count(array_filter($controls, fn ($c) => $c['category'] === 'technical')) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-warning bg-opacity-10 p-3">
                    <i class="bi bi-cpu fs-4 text-warning"></i>
                </div>
                <div>
                    <div class="text-muted small">Process</div>
                    <div class="fw-bold fs-5">
                        <?= count(array_filter($controls, fn ($c) => $c['category'] === 'process')) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-warning bg-opacity-10 p-3">
                    <i class="bi bi-people fs-4 text-warning"></i>
                </div>
                <div>
                    <div class="text-muted small">People</div>
                    <div class="fw-bold fs-5">
                        <?= count(array_filter($controls, fn ($c) => $c['category'] === 'people')) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Table Card -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex align-items-center justify-content-between py-3">
        <span class="fw-semibold small text-uppercase text-muted ls-1">Daftar Control</span>
        <div class="input-group input-group-sm" style="width: 220px;">
            <span class="input-group-text bg-light border-end-0">
                <i class="bi bi-search text-muted"></i>
            </span>
            <input type="text" id="searchInput" class="form-control bg-light border-start-0 ps-0"
                placeholder="Cari control...">
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="vulnerabilityTable">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width:48px">#</th>
                        <th>Nama Control</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th>Cost</th>
                        <th>Dibuat Oleh</th>
                        <th class="text-center" style="width:120px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($controls)): ?>
                        <?php foreach ($controls as $i => $control): ?>
                        <tr>
                            <td class="ps-4 text-muted small"><?= $i + 1 ?></td>
                            <td class="fw-medium"><?= esc($control['name']) ?></td>
                            <td>
                                <?php if ($control['category'] === 'technical'): ?>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-normal">
                                        <i class="bi bi-gear me-1"></i>Technical
                                    </span>
                                <?php elseif ($control['category'] === 'process'): ?>
                                    <span class="badge bg-info-subtle text-info border border-info-subtle fw-normal">
                                        <i class="bi bi-gear me-1"></i>Process
                                    </span>
                                <?php elseif ($control['category'] === 'people'): ?>
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle fw-normal">
                                        <i class="bi bi-person me-1"></i>People
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted small" style="max-width:200px">
                                <span class="text-truncate d-inline-block" style="max-width:180px"
                                    title="<?= esc($control['description']) ?>">
                                    <?= esc($control['description'] ?: '-') ?>
                                </span>
                            </td>
                            <td class="small text-muted">
                                <?= $control['cost'] ?? '-' ?>
                            </td>
                            <td class="small text-muted">
                                <i class="bi bi-person me-1"></i><?= esc($control['creator_name'] ?? 'System') ?>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-danger btn-edit px-2 py-1 me-1"
                                    data-id="<?= $control['id'] ?>"
                                    data-name="<?= esc($control['name']) ?>"
                                    data-description="<?= esc($control['description']) ?>"
                                    data-category="<?= $control['category'] ?>"
                                    data-cost="<?= $control['cost'] ?? '-' ?>"
                                    title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger btn-delete px-2 py-1"
                                    data-id="<?= $control['id'] ?>"
                                    data-name="<?= esc($control['name']) ?>"
                                    title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                                Belum ada data ancaman. <a href="#" data-bs-toggle="modal" data-bs-target="#modalThreats">Tambah sekarang</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if (!empty($controls)): ?>
    <div class="card-footer bg-white small text-muted py-2 px-4">
        Menampilkan <?= count($controls) ?> Control &nbsp;
    </div>
    <?php endif; ?>
</div>


<!-- ===================== MODAL TAMBAH / EDIT ===================== -->
<div class="modal fade" id="modalControls" tabindex="-1" aria-labelledby="modalControlsLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form id="formControls" method="post" action="<?= base_url('controls/store') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="POST" id="formMethod">
                <input type="hidden" name="id" id="inputId">

                <div class="modal-header border-bottom-0 pb-0">
                    <h6 class="modal-title fw-semibold" id="modalControlsLabel">
                        <i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Control Baru
                    </h6>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body pt-3">
                    <!-- Nama -->
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Nama Control <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="inputName" class="form-control form-control-sm"
                            placeholder="Contoh: Kontrol Viruses/Worms" required minlength="3" maxlength="255">
                    </div>

                    <!-- Category -->
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Kategori Control <span class="text-danger">*</span></label>
                        <select name="category" id="inputCategory" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="technical">Technical</option>
                            <option value="process">Process</option>
                            <option value="people">People</option>
                        </select>
                    </div>

                    <div class="mb-3">
    <label class="form-label small fw-medium">Pilih Threat</label>
    <select name="threat_ids[]" class="form-select" multiple required>
        <?php foreach ($threats as $t): ?>
            <option value="<?= $t['id'] ?>">
                <?= esc($t['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <small class="text-muted">Bisa pilih lebih dari satu (CTRL / SHIFT)</small>
</div>

                    <!-- Deskripsi -->
                    <div class="mb-1">
                        <label class="form-label small fw-medium">Deskripsi</label>
                        <textarea name="description" id="inputDescription" class="form-control form-control-sm"
                            rows="3" placeholder="Opsional..."></textarea>
                    </div>

                    <!-- cost -->
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Cost</label>
                        <input type="number" name="cost" id="inputCost" class="form-control form-control-sm" placeholder="Contoh: 1000000">
                    </div>
                </div>

                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-sm btn-light px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary px-4" id="btnSubmit">
                        <i class="bi bi-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- ===================== MODAL KONFIRMASI HAPUS ===================== -->
<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-body text-center py-4">
                <div class="text-danger fs-1 mb-2"><i class="bi bi-exclamation-triangle"></i></div>
                <h6 class="fw-semibold mb-1">Hapus Control?</h6>
                <p class="text-muted small mb-3">
                    Control <strong id="deleteControlName"></strong> akan dihapus permanen.
                </p>
                <form id="formHapus" method="post" action="">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="button" class="btn btn-sm btn-light px-3 me-1" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-danger px-3">
                        <i class="bi bi-trash me-1"></i>Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {
 
    const modalEl    = document.getElementById('modalControls');
    const modalHapus = document.getElementById('modalHapus');
    const form       = document.getElementById('formControls');
    const formHapus  = document.getElementById('formHapus');
    const modalLabel = document.getElementById('modalControlsLabel');
    const btnSubmit  = document.getElementById('btnSubmit');
 
    // Helper: ambil atau buat instance modal (hindari conflict)
    const getModal = (el) => bootstrap.Modal.getOrCreateInstance(el);
 
    // ── Fungsi reset form ke mode Tambah ─────────────────────────
    function resetToAdd() {
        form.reset();
        form.action = '<?= base_url('controls/store') ?>';
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('inputId').value    = '';
        modalLabel.innerHTML = '<i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Control Baru';
        btnSubmit.innerHTML  = '<i class="bi bi-save me-1"></i> Simpan';
    }
 
    // Reset ke mode Tambah setiap modal ditutup
    modalEl.addEventListener('hidden.bs.modal', resetToAdd);
 
    // ── Tombol Tambah (navbar) ────────────────────────────────────
    document.querySelector('[data-bs-target="#modalControls"]')
        .addEventListener('click', resetToAdd);
 
    // ── Tombol Edit ───────────────────────────────────────────────
    document.querySelectorAll('.btn-edit').forEach(function (btn) {
        btn.addEventListener('click', function () {
            // Isi form dengan data dari data-attribute tombol
            form.action = '<?= base_url('controls/update/') ?>' + this.dataset.id;
            document.getElementById('formMethod').value        = 'PUT';
            document.getElementById('inputId').value           = this.dataset.id;
            document.getElementById('inputName').value         = this.dataset.name;
            document.getElementById('inputCategory').value         = this.dataset.category;
            document.getElementById('inputDescription').value  = this.dataset.description;
            document.getElementById('inputCost').value  = this.dataset.cost;
 
            modalLabel.innerHTML = '<i class="bi bi-pencil me-2 text-warning"></i>Edit Control';
            btnSubmit.innerHTML  = '<i class="bi bi-save me-1"></i> Update';
 
            getModal(modalEl).show();
        });
    });
 
    // ── Tombol Hapus ──────────────────────────────────────────────
    document.querySelectorAll('.btn-delete').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('deleteControlName').textContent = this.dataset.name;
            formHapus.action = '<?= base_url('controls/delete/') ?>' + this.dataset.id;
            getModal(modalHapus).show();
        });
    });
 
    // ── Search realtime ───────────────────────────────────────────
    document.getElementById('searchInput').addEventListener('input', function () {
        const keyword = this.value.toLowerCase();
        document.querySelectorAll('#controlsTable tbody tr').forEach(function (row) {
            row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
        });
    });
 
});
</script>

<?php $this->endSection(); ?>