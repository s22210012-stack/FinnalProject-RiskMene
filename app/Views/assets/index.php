<?php $this->extend('layout/main'); ?>
<?php $this->section('content'); ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-semibold mb-1">
            <i class="bi bi-hdd-stack me-2 text-danger"></i>Manajemen Assets
        </h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active">Asset</li>
            </ol>
        </nav>
    </div>
    <button class="btn btn-danger btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalAset">
        <i class="bi bi-plus-lg me-1"></i> Tambah Asset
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
    <div class="col-sm-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-primary bg-opacity-10 p-3">
                    <i class="bi bi-hdd-stack fs-4 text-primary"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Asset</div>
                    <div class="fw-bold fs-5"><?= count($assets) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-success bg-opacity-10 p-3">
                    <i class="bi bi-box-seam fs-4 text-success"></i>
                </div>
                <div>
                    <div class="text-muted small">Tangible</div>
                    <div class="fw-bold fs-5">
                        <?= count(array_filter($assets, fn ($a) => $a['type'] === 'tangible')) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-warning bg-opacity-10 p-3">
                    <i class="bi bi-lightbulb fs-4 text-warning"></i>
                </div>
                <div>
                    <div class="text-muted small">Intangible</div>
                    <div class="fw-bold fs-5">
                        <?= count(array_filter($assets, fn ($a) => $a['type'] === 'intangible')) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Table Card -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex align-items-center justify-content-between py-3">
        <span class="fw-semibold small text-uppercase text-muted ls-1">Daftar Asset</span>
        <div class="input-group input-group-sm" style="width: 220px;">
            <span class="input-group-text bg-light border-end-0">
                <i class="bi bi-search text-muted"></i>
            </span>
            <input type="text" id="searchInput" class="form-control bg-light border-start-0 ps-0"
                placeholder="Cari Asset...">
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="assetTable">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width:48px">#</th>
                        <th>Nama Asset</th>
                        <th>Tipe</th>
                        <th>Nilai Asset</th>
                        <th>Deskripsi</th>
                        <th class="text-center" style="width:120px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($assets)): ?>
                        <?php foreach ($assets as $i => $asset): ?>
                        <tr>
                            <td class="ps-4 text-muted small"><?= $i + 1 ?></td>
                            <td class="fw-medium"><?= esc($asset['name']) ?></td>
                            <td>
                                <?php if ($asset['type'] === 'tangible'): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle fw-normal">
                                        <i class="bi bi-box-seam me-1"></i>Tangible
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle fw-normal">
                                        <i class="bi bi-lightbulb me-1"></i>Intangible
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="fw-semibold text-primary">
                                Rp <?= number_format($asset['value'], 0, ',', '.') ?>
                            </td>
                            <td class="text-muted small" style="max-width:200px">
                                <span class="text-truncate d-inline-block" style="max-width:180px"
                                    title="<?= esc($asset['description']) ?>">
                                    <?= esc($asset['description'] ?: '-') ?>
                                </span>
                            </td>
                            <td class="small text-muted">
                                <i class="bi bi-person me-1"></i><?= esc($asset['creator_name'] ?? 'System') ?>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-danger btn-edit px-2 py-1 me-1"
                                    data-id="<?= $asset['id'] ?>"
                                    data-name="<?= esc($asset['name']) ?>"
                                    data-type="<?= $asset['type'] ?>"
                                    data-value="<?= $asset['value'] ?>"
                                    data-description="<?= esc($asset['description']) ?>"
                                    title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger btn-delete px-2 py-1"
                                    data-id="<?= $asset['id'] ?>"
                                    data-name="<?= esc($asset['name']) ?>"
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
                                Belum ada data Asset. <a href="#" data-bs-toggle="modal" data-bs-target="#modalAset">Tambah sekarang</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if (!empty($assets)): ?>
    <div class="card-footer bg-white small text-muted py-2 px-4">
        Menampilkan <?= count($assets) ?> Asset &nbsp;|&nbsp;
        Total Nilai: <strong class="text-primary">Rp <?= number_format($totalValue, 0, ',', '.') ?></strong>
    </div>
    <?php endif; ?>
</div>


<!-- ===================== MODAL TAMBAH / EDIT ===================== -->
<div class="modal fade" id="modalAset" tabindex="-1" aria-labelledby="modalAsetLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form id="formAset" method="post" action="<?= base_url('assets/store') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="POST" id="formMethod">
                <input type="hidden" name="id" id="inputId">

                <div class="modal-header border-bottom-0 pb-0">
                    <h6 class="modal-title fw-semibold" id="modalAsetLabel">
                        <i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Asset Baru
                    </h6>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body pt-3">
                    <!-- Nama -->
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Nama Asset <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="inputName" class="form-control form-control-sm"
                            placeholder="Contoh: Server Utama" required minlength="3" maxlength="255">
                    </div>

                    <!-- Tipe -->
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Tipe Asset <span class="text-danger">*</span></label>
                        <select name="type" id="inputType" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Tipe --</option>
                            <option value="tangible">Tangible (Berwujud)</option>
                            <option value="intangible">Intangible (Tak Berwujud)</option>
                        </select>
                    </div>

                    <!-- Nilai -->
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Nilai Asset(Rp) <span class="text-danger">*</span></label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="value" id="inputValue" class="form-control"
                                placeholder="0" min="1" step="any" required>
                        </div>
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
                <h6 class="fw-semibold mb-1">Hapus Asset</h6>
                <p class="text-muted small mb-3">
                    Asset <strong id="deleteAssetName"></strong> akan dihapus permanen.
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
 
    const modalEl    = document.getElementById('modalAset');
    const modalHapus = document.getElementById('modalHapus');
    const form       = document.getElementById('formAset');
    const formHapus  = document.getElementById('formHapus');
    const modalLabel = document.getElementById('modalAsetLabel');
    const btnSubmit  = document.getElementById('btnSubmit');
 
    // Helper: ambil atau buat instance modal (hindari conflict)
    const getModal = (el) => bootstrap.Modal.getOrCreateInstance(el);
 
    // ── Fungsi reset form ke mode Tambah ─────────────────────────
    function resetToAdd() {
        form.reset();
        form.action = '<?= base_url('assets/store') ?>';
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('inputId').value    = '';
        modalLabel.innerHTML = '<i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Asset Baru';
        btnSubmit.innerHTML  = '<i class="bi bi-save me-1"></i> Simpan';
    }
 
    // Reset ke mode Tambah setiap modal ditutup
    modalEl.addEventListener('hidden.bs.modal', resetToAdd);
 
    // ── Tombol Tambah (navbar) ────────────────────────────────────
    document.querySelector('[data-bs-target="#modalAset"]')
        .addEventListener('click', resetToAdd);
 
    // ── Tombol Edit ───────────────────────────────────────────────
    document.querySelectorAll('.btn-edit').forEach(function (btn) {
        btn.addEventListener('click', function () {
            // Isi form dengan data dari data-attribute tombol
            form.action = '<?= base_url('assets/update/') ?>' + this.dataset.id;
            document.getElementById('formMethod').value        = 'PUT';
            document.getElementById('inputId').value           = this.dataset.id;
            document.getElementById('inputName').value         = this.dataset.name;
            document.getElementById('inputType').value         = this.dataset.type;
            document.getElementById('inputValue').value        = this.dataset.value;
            document.getElementById('inputDescription').value  = this.dataset.description;
 
            modalLabel.innerHTML = '<i class="bi bi-pencil me-2 text-warning"></i>Edit Asset';
            btnSubmit.innerHTML  = '<i class="bi bi-save me-1"></i> Update';
 
            getModal(modalEl).show();
        });
    });
 
    // ── Tombol Hapus ──────────────────────────────────────────────
    document.querySelectorAll('.btn-delete').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('deleteAssetName').textContent = this.dataset.name;
            formHapus.action = '<?= base_url('assets/delete/') ?>' + this.dataset.id;
            getModal(modalHapus).show();
        });
    });
 
    // ── Search realtime ───────────────────────────────────────────
    document.getElementById('searchInput').addEventListener('input', function () {
        const keyword = this.value.toLowerCase();
        document.querySelectorAll('#assetTable tbody tr').forEach(function (row) {
            row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
        });
    });
 
});
</script>

<?php $this->endSection(); ?>