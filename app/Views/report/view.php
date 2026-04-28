<?php $this->extend('layout/main'); ?>
<?php $this->section('content'); ?>

<div class="d-flex align-items-start justify-content-between mb-4">
    <div>
        <h4 class="fw-semibold mb-1">
            <i class="bi bi-bar-chart-line me-2 text-primary"></i>Detail Analisis
        </h4>
        <nav>
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item">
                    <a href="<?= base_url('dashboard') ?>">Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="<?= base_url('report/history') ?>">History</a>
                </li>
                <li class="breadcrumb-item active">Detail</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <!-- Tombol Print — buka tab baru -->
        <a href="<?= base_url('report/print/' . $result['id']) ?>"
            target="_blank"
            class="btn btn-sm btn-outline-secondary px-3">
            <i class="bi bi-printer me-1"></i> Print / PDF
        </a>
        <a href="<?= base_url('report/history') ?>" class="btn btn-sm btn-secondary px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<!-- <div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-semibold mb-1">
            <i class="bi bi-bar-chart-line me-2 text-primary"></i>Detail Analisis
        </h4>
        <nav>
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item">
                    <a href="<?php // base_url('dashboard')?>">Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="<?php // base_url('report/history')?>">History</a>
                </li>
                <li class="breadcrumb-item active">Detail</li>
            </ol>
        </nav>
    </div>

    <a href="<?php // base_url('report/history')?>" class="btn btn-sm btn-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div> -->

<!-- INFO UTAMA -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <small class="text-muted">Nama Analisis</small>
                <div class="fw-semibold"><?= esc($result['analysis_name']) ?></div>
            </div>
            <div class="col-md-3">
                <small class="text-muted">Tanggal Analisis</small>
                <div><?= esc($result['analysis_date']) ?></div>
            </div>
            <div class="col-md-3">
                <small class="text-muted">Dibuat Pada</small>
                <div><?= date('d M Y H:i', strtotime($result['created_at'])) ?></div>
            </div>

            <?php
            $total = array_sum(array_column($threatImportance, 'importance'));
$count = max(count($threatImportance), 1);
$avg   = $total / $count;

if ($avg >= 75) {
    $label = 'High Risk';
    $class = 'danger';
} elseif ($avg >= 30) {
    $label = 'Medium Risk';
    $class = 'warning';
} else {
    $label = 'Low Risk';
    $class = 'success';
}
?>

            <div class="col-md-2">
                <small class="text-muted">Risk Level</small><br>
                <span class="badge bg-<?= $class ?>-subtle text-<?= $class ?> border border-<?= $class ?>-subtle">
                    <?= $label ?>
                </span>
            </div>
        </div>
    </div>
</div>

<!-- IMPACT -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="card-header bg-white fw-semibold">
            Impact Analysis
        </div>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Vulnerability</th>
                        <th>Category</th>
                        <th>Impact</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($impact as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= esc($row['vulnerability']) ?></td>
                        <td><?= esc($row['category']) ?></td>
                        <td class="fw-semibold text-danger">
                            <?= number_format($row['impact'], 0, ',', '.') ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- THREAT IMPORTANCE -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="card-header bg-white fw-semibold">
            Threat Importance
        </div>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Threat</th>
                        <th>Category</th>
                        <th>Importance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($threatImportance as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= esc($row['name']) ?></td>
                        <td><?= esc($row['category']) ?></td>
                        <td class="fw-semibold text-warning">
                            <?= number_format($row['importance'], 0, ',', '.') ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- CONTROL VALUE -->
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="card-header bg-white fw-semibold">
            Control Value
        </div>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Control</th>
                        <th>Category</th>
                        <th>Value</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($controlValue as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= esc($row['name']) ?></td>
                        <td><?= esc($row['category']) ?></td>
                        <td class="fw-semibold text-success">
                            <?= number_format($row['value'], 0, ',', '.') ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $this->endSection(); ?>