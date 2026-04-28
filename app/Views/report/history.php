<?php $this->extend('layout/main'); ?>
<?php $this->section('content'); ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-semibold mb-1">
            <i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Analisis
        </h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active">History</li>
            </ol>
        </nav>
    </div>
    <a href="<?= base_url('report/full-analysis') ?>" class="btn btn-primary btn-sm px-3">
        <i class="bi bi-plus-lg me-1"></i> Analisis Baru
    </a>
</div>

<!-- Alert -->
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

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex align-items-center justify-content-between py-3">
        <span class="fw-semibold small text-uppercase text-muted">Daftar Riwayat Analisis</span>
        <div class="input-group input-group-sm" style="width:220px">
            <span class="input-group-text bg-light border-end-0">
                <i class="bi bi-search text-muted"></i>
            </span>
            <input type="text" id="searchInput" class="form-control bg-light border-start-0 ps-0"
                placeholder="Cari analisis...">
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="historyTable">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width:48px">#</th>
                        <th>Nama Analisis</th>
                        <th>Tanggal Analisis</th>
                        <th>Risk Level</th>
                        <th>Dibuat Oleh</th>
                        <th>Dibuat Pada</th>
                        <th class="text-center" style="width:100px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($results)): ?>
                        <?php foreach ($results as $i => $row):
                            // Hitung risk level dari threat_importance_json
                            $threatData  = json_decode($row['threat_importance_json'], true) ?? [];
                            $threatTotal = array_sum($threatData);
                            $threatCount = max(count($threatData), 1);
                            $avgThreat   = $threatTotal / $threatCount;

                            if ($avgThreat >= 75) {
                                $riskLabel = 'High Risk';
                                $riskClass = 'danger';
                            } elseif ($avgThreat >= 30) {
                                $riskLabel = 'Medium Risk';
                                $riskClass = 'warning';
                            } else {
                                $riskLabel = 'Low Risk';
                                $riskClass = 'success';
                            }
                            ?>
                        <tr>
                            <td class="ps-4 text-muted small"><?= $i + 1 ?></td>
                            <td class="fw-medium"><?= esc($row['analysis_name']) ?></td>
                            <td class="small text-muted">
                                <i class="bi bi-calendar3 me-1"></i><?= esc($row['analysis_date']) ?>
                            </td>
                            <td>
                                <span class="badge bg-<?= $riskClass ?>-subtle text-<?= $riskClass ?> border border-<?= $riskClass ?>-subtle fw-normal">
                                    <?= $riskLabel ?>
                                </span>
                            </td>
                            <td class="small text-muted">
                                <i class="bi bi-person me-1"></i><?= esc($row['creator'] ?? 'System') ?>
                            </td>
                            <td class="small text-muted">
                                <?= date('d M Y H:i', strtotime($row['created_at'])) ?>
                            </td>
                            <td class="text-center">
                                <a href="<?= base_url('report/view/' . $row['id']) ?>"
                                    class="btn btn-sm btn-outline-primary px-2 py-1" title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                                Belum ada riwayat analisis.
                                <a href="<?= base_url('report/full-analysis') ?>">Buat analisis baru</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if (!empty($results)): ?>
    <div class="card-footer bg-white small text-muted py-2 px-4">
        Total <?= count($results) ?> riwayat analisis
    </div>
    <?php endif; ?>
</div>

<script>
document.getElementById('searchInput').addEventListener('input', function () {
    const keyword = this.value.toLowerCase();
    document.querySelectorAll('#historyTable tbody tr').forEach(function (row) {
        row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
    });
});
</script>

<?php $this->endSection(); ?>