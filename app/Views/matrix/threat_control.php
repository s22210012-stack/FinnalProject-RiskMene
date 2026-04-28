<?php $this->extend('layout/main'); ?>
<?php $this->section('content'); ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-semibold mb-1">
            <i class="bi bi-grid-3x3-gap me-2 text-primary"></i>Matriks Ancaman vs Kontrol
        </h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active">Ancaman vs Kontrol</li>
            </ol>
        </nav>
    </div>
    <button class="btn btn-primary btn-sm px-3" id="btnSimpanSemua">
        <i class="bi bi-save me-1"></i> Simpan Matriks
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

<?php if (empty($threats) || empty($controls)): ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5 text-muted">
            <i class="bi bi-exclamation-circle fs-2 d-block mb-2 opacity-50"></i>
            <?php if (empty($threats) && empty($controls)): ?>
                Data ancaman dan kontrol belum tersedia.
            <?php elseif (empty($assets)): ?>
                Data aset belum tersedia. <a href="<?= base_url('assets') ?>">Tambah aset</a> terlebih dahulu.
            <?php else: ?>
                Data kontrol belum tersedia. <a href="<?= base_url('controls') ?>">Tambah kontrol</a> terlebih dahulu.
            <?php endif; ?>
        </div>
    </div>

<?php else: ?>

<?php

    ?>

<!-- Legend + info tanggal -->
<div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <span class="small text-muted me-1">Koefisien:</span>
        <span class="badge coef-badge coef-0">0 — Tidak Relevan</span>
        <span class="badge coef-badge coef-1">1 — Rendah</span>
        <span class="badge coef-badge coef-2">2 — Sedang</span>
        <span class="badge coef-badge coef-3">3 — Tinggi</span>
    </div>
    <div class="small text-muted">
        <i class="bi bi-calendar3 me-1"></i>
        Analisis terakhir: <strong><?= esc($analysisDate) ?></strong>
        &nbsp;|&nbsp; Disimpan dengan tanggal: <strong><?= date('Y-m-d') ?></strong>
    </div>
</div>

<!-- Matrix -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <form id="formMatriks" method="post" action="<?= base_url('matrix/save-threat-control') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="analysis_date" value="<?= date('Y-m-d') ?>">

                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="sticky-col bg-dark text-white" style="min-width:200px; max-width:220px">
                                <div class="small fw-normal text-white-50 mb-1">Kontrol</div>
                                <div class="d-flex align-items-center gap-1 opacity-75">
                                    <i class="bi bi-arrow-down-square-fill"></i>
                                    <span class="small">/ Ancaman</span>
                                    <i class="bi bi-arrow-right-square-fill"></i>
                                </div>
                            </th>
                            <?php foreach ($threats as $threat): ?>
                            <th class="text-center text-white" style="min-width:140px">
                                <div class="fw-medium small"><?= esc($threat['name']) ?></div>
                            </th>
                            <?php endforeach; ?>
                        </tr>
                        <tr>        
                            <th class="sticky-col">Input Threat Importance <i class="bi bi-arrow-right"></i></th>
                            
                            <?php foreach ($calcThreatImportance['threatImportance'] as $threatImportance):?>
                                <th class="text-center text-white" style="min-width:140px">
                                    
                                    <?= number_format($threatImportance['importance'], 0, ',', '.') ?>
                                </th>
                            <?php endforeach;?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($controls as $control): ?>
                        <tr>
                            <td class="sticky-col bg-light" style="min-width:200px; max-width:220px">
                                <div class="fw-semibold small text-dark"><?= esc($control['name']) ?></div>
                                <?php if (!empty($control['category'])): ?>
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle fw-normal mt-1" style="font-size:10px">
                                        <?= esc($control['category']) ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <?php foreach ($threats as $threat):
                                // Nama field sesuai controller: coeff_{threat_id}_{vuln_id}
                                $coef = $coeffMap[$threat['id']][$control['id']] ?? 0;
                                // echo $coef;
                                ?>
                            <td class="text-center p-2">
                                <select
                                    name="coeff_<?= $threat['id'] ?>_<?= $control['id'] ?>"
                                    class="form-select form-select-sm coef-select coef-bg-<?= $coef ?> text-center"
                                    style="min-width:120px; cursor:pointer; font-size:12px; font-weight:500">
                                    <option value="0" <?= $coef == 0 ? 'selected' : '' ?>>0 – Tidak Relevan <?= $coef ?></option>
                                    <option value="1" <?= $coef == 1 ? 'selected' : '' ?>>1 – Rendah <?= $coef ?></option>
                                    <option value="2" <?= $coef == 2 ? 'selected' : '' ?>>2 – Sedang <?= $coef ?></option>
                                    <option value="3" <?= $coef == 3 ? 'selected' : '' ?>>3 – Tinggi <?= $coef ?></option>
                                </select>
                            </td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </form>
        </div>
    </div>
    <div class="card-footer bg-white small text-muted py-2 px-4 d-flex justify-content-between align-items-center">
        <span>
            <i class="bi bi-grid me-1"></i>
            <?= count($threats) ?> Ancaman &times; <?= count($controls) ?> Kontrol
            = <strong><?= count($threats) * count($controls) ?> sel</strong>
        </span>
        <span id="summaryChanged" class="text-primary fw-medium d-none">
            <i class="bi bi-pencil-square me-1"></i>
            <span id="changedCount">0</span> sel diubah
        </span>
    </div>
</div>

<!-- Impact per Ancaman -->
<?php
$totalControlValue = array_sum(array_column($calcControlValue, 'value'));
// dd($calcControlValue, $maxControlValue, $totalControlValue);
?>

<?php if (!empty($calcControlValue) && $totalControlValue > 0): ?>
<div class="card border-0 shadow-sm mt-4">
    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
        <span class="fw-semibold small text-uppercase text-muted">
            <i class="bi bi-shield-exclamation me-1"></i>Kepentingan Kontrol (Control Importance)
        </span>
        <span class="small text-muted">Importance = Σ (Impact Ancaman × Koefisien Kontrol)</span>
    </div>
    <div class="card-body">
        <div class="d-flex flex-column gap-3">
            <?php foreach ($calcControlValue as $item):
                $pct = $maxControlValue > 0 ? round(($item['value'] / $maxControlValue) * 100) : 0;

                if ($pct >= 75) {
                    $barColor = 'bg-danger';
                    $badge    = '<span class="badge bg-danger-subtle text-danger border border-danger-subtle">Tinggi</span>';
                } elseif ($pct >= 40) {
                    $barColor = 'bg-warning';
                    $badge    = '<span class="badge bg-warning-subtle text-warning border border-warning-subtle">Sedang</span>';
                } else {
                    $barColor = 'bg-success';
                    $badge    = '<span class="badge bg-success-subtle text-success border border-success-subtle">Rendah</span>';
                }
                ?>
            <div>
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <div class="d-flex align-items-center gap-2">
                        <span class="small fw-semibold"><?= esc($item['name']) ?></span>
                        <?php if (!empty($item['category'])): ?>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle fw-normal" style="font-size:10px">
                                <?= esc($item['category']) ?>
                            </span>
                        <?php endif; ?>
                        <?= $badge ?>
                    </div>
                    <span class="small fw-bold text-dark">
                        Rp <?= number_format($item['value'], 0, ',', '.') ?>
                    </span>
                </div>
                <div class="progress" style="height:10px; border-radius:6px;">
                    <div class="progress-bar <?= $barColor ?>"
                        role="progressbar"
                        style="width: <?= $pct ?>%"
                        aria-valuenow="<?= $pct ?>"
                        aria-valuemin="0"
                        aria-valuemax="100">
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="card-footer bg-white small text-muted py-2 px-4">
        Total kepentingan ancaman:
        <strong class="text-dark">
            Rp <?= number_format($totalControlValue, 0, ',', '.') ?>
        </strong>
    </div>
</div>
<?php endif; ?>

<?php endif; ?>

<style>
.sticky-col {
    position: sticky;
    left: 0;
    z-index: 2;
    border-right: 2px solid #dee2e6 !important;
}
thead .sticky-col { z-index: 3; }

.coef-select { border-radius: 6px; transition: background 0.15s; }
.coef-bg-0 { background-color: #f8f9fa !important; color: #6c757d !important; }
.coef-bg-1 { background-color: #d1e7dd !important; color: #0f5132 !important; }
.coef-bg-2 { background-color: #fff3cd !important; color: #664d03 !important; }
.coef-bg-3 { background-color: #f8d7da !important; color: #842029 !important; }

.coef-badge { font-size:11px; font-weight:500; padding:5px 10px; border-radius:20px; }
.coef-0 { background:#f8f9fa; color:#6c757d; border:1px solid #dee2e6; }
.coef-1 { background:#d1e7dd; color:#0f5132; }
.coef-2 { background:#fff3cd; color:#664d03; }
.coef-3 { background:#f8d7da; color:#842029; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    let changedCount = 0;

    document.querySelectorAll('.coef-select').forEach(function (select) {
        select.addEventListener('change', function () {
            this.className = this.className.replace(/coef-bg-\d/, '');
            this.classList.add('coef-bg-' + this.value);

            changedCount++;
            document.getElementById('changedCount').textContent = changedCount;
            document.getElementById('summaryChanged').classList.remove('d-none');
        });
    });

    document.getElementById('btnSimpanSemua').addEventListener('click', function () {
        document.getElementById('formMatriks').submit();
    });

});
</script>

<?php $this->endSection(); ?>