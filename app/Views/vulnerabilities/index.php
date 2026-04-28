<?php $this->extend('layout/main'); ?>
<?php $this->section('content'); ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-semibold mb-1">
            <i class="bi bi-hdd-stack me-2 text-primary"></i>Manajemen Vulnerabilities
        </h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active">Vulnerabilities</li>
            </ol>
        </nav>
    </div>
    <button class="btn btn-danger btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalKerentanan">
        <i class="bi bi-plus-lg me-1"></i> Tambah Vulnerabilites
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
                    <div class="text-muted small">Total Vulnerabilities</div>
                    <div class="fw-bold fs-5"><?= count($vulnerabilities) ?></div>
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
                        <?= count(array_filter($vulnerabilities, fn ($v) => $v['category'] === 'technical')) ?>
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
                        <?= count(array_filter($vulnerabilities, fn ($v) => $v['category'] === 'process')) ?>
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
                        <?= count(array_filter($vulnerabilities, fn ($v) => $v['category'] === 'people')) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Table Card -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex align-items-center justify-content-between py-3">
        <span class="fw-semibold small text-uppercase text-muted ls-1">Daftar Vulnerabilities</span>
        <div class="input-group input-group-sm" style="width: 220px;">
            <span class="input-group-text bg-light border-end-0">
                <i class="bi bi-search text-muted"></i>
            </span>
            <input type="text" id="searchInput" class="form-control bg-light border-start-0 ps-0"
                placeholder="Cari Vulnerabilities...">
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="vulnerabilityTable">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width:48px">#</th>
                        <th>Nama Vulnerabilities</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th class="text-center" style="width:120px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($vulnerabilities)): ?>
                        <?php foreach ($vulnerabilities as $i => $vulnerability): ?>
                        <tr>
                            <td class="ps-4 text-muted small"><?= $i + 1 ?></td>
                            <td class="fw-medium"><?= esc($vulnerability['name']) ?></td>
                            <td>
                                <?php if ($vulnerability['category'] === 'technical'): ?>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-normal">
                                        <i class="bi bi-gear me-1"></i>Technical
                                    </span>
                                <?php elseif ($vulnerability['category'] === 'process'): ?>
                                    <span class="badge bg-info-subtle text-info border border-info-subtle fw-normal">
                                        <i class="bi bi-gear me-1"></i>Process
                                    </span>
                                <?php elseif ($vulnerability['category'] === 'people'): ?>
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle fw-normal">
                                        <i class="bi bi-person me-1"></i>People
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted small" style="max-width:200px">
                                <span class="text-truncate d-inline-block" style="max-width:180px"
                                    title="<?= esc($vulnerability['description']) ?>">
                                    <?= esc($vulnerability['description'] ?: '-') ?>
                                </span>
                            </td>
                            <td class="small text-muted">
                                <i class="bi bi-person me-1"></i><?= esc($vulnerability['creator_name'] ?? 'System') ?>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-danger btn-edit px-2 py-1 me-1"
                                    data-id="<?= $vulnerability['id'] ?>"
                                    data-name="<?= esc($vulnerability['name']) ?>"
                                    data-description="<?= esc($vulnerability['description']) ?>"
                                    data-category="<?= $vulnerability['category'] ?>"
                                    title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger btn-delete px-2 py-1"
                                    data-id="<?= $vulnerability['id'] ?>"
                                    data-name="<?= esc($vulnerability['name']) ?>"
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
                                Belum ada data Vulnerabilities. <a href="#" data-bs-toggle="modal" data-bs-target="#modalVulnerability">Tambah sekarang</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if (!empty($vulnerabilities)): ?>
    <div class="card-footer bg-white small text-muted py-2 px-4">
        Menampilkan <?= count($vulnerabilities) ?> Vulnerabilities &nbsp;
    </div>
    <?php endif; ?>
</div>


<!-- ===================== MODAL TAMBAH / EDIT ===================== -->
<div class="modal fade" id="modalKerentanan" tabindex="-1" aria-labelledby="modalKerentananLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form id="formKerentanan" method="post" action="<?= base_url('vulnerabilities/store') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="POST" id="formMethod">
                <input type="hidden" name="id" id="inputId">

                <div class="modal-header border-bottom-0 pb-0">
                    <h6 class="modal-title fw-semibold" id="modalKerentananLabel">
                        <i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Vulnerabilities Baru
                    </h6>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body pt-3">
                    <!-- Nama -->
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Nama Vulnerabilities <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="inputName" class="form-control form-control-sm"
                            placeholder="Contoh: Kerentanan Serangan Jaringan" required minlength="3" maxlength="255">
                    </div>

                    <!-- Category -->
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Kategori Vulnerabilities <span class="text-danger">*</span></label>
                        <select name="category" id="inputCategory" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="technical">Technical</option>
                            <option value="process">Process</option>
                            <option value="people">People</option>
                        </select>
                    </div>

                    <div class="mb-3">
    <label class="form-label small fw-medium">
        Pilih Asset <span class="text-danger">*</span>
    </label>

    <select name="asset_ids[]" class="form-select form-select-sm" multiple required>
    <?php foreach ($assets as $asset): ?>
        <option value="<?= $asset['id']; ?>">
            <?= esc($asset['name']); ?>
        </option>
    <?php endforeach; ?>
</select>

<small class="text-muted">
    Tekan CTRL / SHIFT untuk pilih lebih dari satu asset
</small>
</div>

                    <!-- Deskripsi -->
                    <div class="mb-1">
                        <label class="form-label small fw-medium">Deskripsi</label>
                        <textarea name="description" id="inputDescription" class="form-control form-control-sm"
                            rows="3" placeholder="Opsional..."></textarea>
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
                <h6 class="fw-semibold mb-1">Hapus Vulnerabilities?</h6>
                <p class="text-muted small mb-3">
                    Vulnerabilities <strong id="deleteVulnerabilityName"></strong> akan dihapus permanen.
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
 
    const modalEl    = document.getElementById('modalKerentanan');
    const modalHapus = document.getElementById('modalHapus');
    const form       = document.getElementById('formKerentanan');
    const formHapus  = document.getElementById('formHapus');
    const modalLabel = document.getElementById('modalKerentananLabel');
    const btnSubmit  = document.getElementById('btnSubmit');
 
    // Helper: ambil atau buat instance modal (hindari conflict)
    const getModal = (el) => bootstrap.Modal.getOrCreateInstance(el);
 
    // ── Fungsi reset form ke mode Tambah ─────────────────────────
    function resetToAdd() {
        form.reset();
        form.action = '<?= base_url('vulnerabilities/store') ?>';
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('inputId').value    = '';
        modalLabel.innerHTML = '<i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Vulnerabilities Baru';
        btnSubmit.innerHTML  = '<i class="bi bi-save me-1"></i> Simpan';
    }
 
    // Reset ke mode Tambah setiap modal ditutup
    modalEl.addEventListener('hidden.bs.modal', resetToAdd);
 
    // ── Tombol Tambah (navbar) ────────────────────────────────────
    document.querySelector('[data-bs-target="#modalKerentanan"]')
        .addEventListener('click', resetToAdd);
 
    // ── Tombol Edit ───────────────────────────────────────────────
    document.querySelectorAll('.btn-edit').forEach(function (btn) {
        btn.addEventListener('click', function () {
            // Isi form dengan data dari data-attribute tombol
            form.action = '<?= base_url('vulnerabilities/update/') ?>' + this.dataset.id;
            document.getElementById('formMethod').value        = 'PUT';
            document.getElementById('inputId').value           = this.dataset.id;
            document.getElementById('inputName').value         = this.dataset.name;
            document.getElementById('inputCategory').value         = this.dataset.category;
            document.getElementById('inputDescription').value  = this.dataset.description;
 
            modalLabel.innerHTML = '<i class="bi bi-pencil me-2 text-warning"></i>Edit Vulnerabilities';
            btnSubmit.innerHTML  = '<i class="bi bi-save me-1"></i> Update';
 
            getModal(modalEl).show();
        });
    });
 
    // ── Tombol Hapus ──────────────────────────────────────────────
    document.querySelectorAll('.btn-delete').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('deleteVulnerabilityName').textContent = this.dataset.name;
            formHapus.action = '<?= base_url('vulnerabilities/delete/') ?>' + this.dataset.id;
            getModal(modalHapus).show();
        });
    });
 
    // ── Search realtime ───────────────────────────────────────────
    document.getElementById('searchInput').addEventListener('input', function () {
        const keyword = this.value.toLowerCase();
        document.querySelectorAll('#vulnerabilityTable tbody tr').forEach(function (row) {
            row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
        });
    });
 
});
</script>

<?php $this->endSection(); ?>

ini adalah file views/vulnerabilities/index.php. tolong ubah yang perlu. jangan mengubah yang lain<