<?php $this->extend('layout/main'); ?>
<?php $this->section('content'); ?>

<?php
// ── Pre-process data ──────────────────────────────────────────────────────────

// Impact per Kerentanan (dari $impact — array ['nama_vuln' => nilai])
$impactTertinggi = max(array_column($impact['impactData'], 'impact'));
$impactMax  = !empty($impactTertinggi) ? $impactTertinggi : 0;

// Threat Importance (dari $threatImportance — array ['nama_threat' => nilai])
arsort($threatImportance['threatImportance']);
$threatMax   = !empty($threatImportance['threatImportance']) ? max(array_column($threatImportance['threatImportance'], 'importance')) : 0;
$threatTotal = array_sum(array_column($threatImportance['threatImportance'], 'importance'));
// dd($threatImportance, $threatMax, $threatTotal);

// Control Value (dari $controlValue — array ['nama_control' => nilai])
arsort($controlValue['controlValue']);
$controlMax   = !empty($controlValue['controlValue']) ? max($controlValue['controlValue']) : 0;
$controlTotal = array_sum($controlValue['controlValue']);

// Risk Level
$riskLevel = 'Low Risk';
$riskClass = 'success';
$riskIcon  = 'bi-shield-check';
if ($threatTotal > 0) {
    $avgThreat = $threatTotal / max(count($threatImportance), 1);
    if ($avgThreat >= 75) {
        $riskLevel = 'High Risk';
        $riskClass = 'danger';
        $riskIcon = 'bi-shield-x';
    } elseif ($avgThreat >= 30) {
        $riskLevel = 'Medium Risk';
        $riskClass = 'warning';
        $riskIcon = 'bi-shield-exclamation';
    }
}

// Helper: badge + bar color berdasarkan pct
function riskBadge($pct)
{
    if ($pct >= 75) {
        return ['bg-danger',  'bg-danger-subtle text-danger border-danger-subtle',  'Tinggi'];
    }
    if ($pct >= 40) {
        return ['bg-warning', 'bg-warning-subtle text-warning border-warning-subtle', 'Sedang'];
    }
    return ['bg-success', 'bg-success-subtle text-success border-success-subtle', 'Rendah'];
}
?>

<!-- Header -->
<div class="d-flex align-items-start justify-content-between mb-4">
    <div>
        <h4 class="fw-semibold mb-1">
            <i class="bi bi-clipboard-data me-2 text-primary"></i>Full Analysis
        </h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active">Full Analysis</li>
            </ol>
        </nav>
    </div>
    <!-- Tombol simpan analisis -->
    <button class="btn btn-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalSimpan">
        <i class="bi bi-save me-1"></i> Simpan Analisis
    </button>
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

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-primary bg-opacity-10 p-3">
                    <i class="bi bi-hdd-stack fs-4 text-primary"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Aset</div>
                    <div class="fw-bold fs-5"><?= count($assets) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-warning bg-opacity-10 p-3">
                    <i class="bi bi-exclamation-triangle fs-4 text-warning"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Impact</div>
                    <div class="fw-bold fs-6">Rp <?= number_format($impactTotal, 0, ',', '.') ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-danger bg-opacity-10 p-3">
                    <i class="bi bi-shield-exclamation fs-4 text-danger"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Ancaman</div>
                    <div class="fw-bold fs-6">Rp <?= number_format($threatTotal, 0, ',', '.') ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 bg-<?= $riskClass ?> bg-opacity-10 p-3">
                    <i class="bi <?= $riskIcon ?> fs-4 text-<?= $riskClass ?>"></i>
                </div>
                <div>
                    <div class="text-muted small">Risk Level</div>
                    <span class="badge bg-<?= $riskClass ?> fs-6 fw-semibold"><?= $riskLevel ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tab Navigation -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white pt-3 pb-0">
        <ul class="nav nav-tabs" id="analysisTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-medium small px-4" id="tab-impact" data-bs-toggle="tab"
                    data-bs-target="#pane-impact" type="button" role="tab">
                    <i class="bi bi-bar-chart me-1 text-warning"></i>Impact Kerentanan
                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle ms-1 fw-normal">
                        <?= count($impact) ?>
                    </span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-medium small px-4" id="tab-threat" data-bs-toggle="tab"
                    data-bs-target="#pane-threat" type="button" role="tab">
                    <i class="bi bi-shield-exclamation me-1 text-danger"></i>Kepentingan Ancaman
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle ms-1 fw-normal">
                        <?= count($threatImportance) ?>
                    </span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-medium small px-4" id="tab-control" data-bs-toggle="tab"
                    data-bs-target="#pane-control" type="button" role="tab">
                    <i class="bi bi-shield-check me-1 text-success"></i>Nilai Kontrol
                    <span class="badge bg-success-subtle text-success border border-success-subtle ms-1 fw-normal">
                        <?= count($controlValue) ?>
                    </span>
                </button>
            </li>
        </ul>
    </div>

    <div class="tab-content" id="analysisTabContent">

        <!-- ══ TAB 1: Impact per Kerentanan ══════════════════════════════ -->
        <div class="tab-pane fade show active p-4" id="pane-impact" role="tabpanel">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-semibold mb-0">Dampak per Kerentanan</h6>
                    <span class="text-muted small">Impact = Σ (Nilai Aset × Koefisien)</span>
                </div>
                <span class="small text-muted">
                    Total: <strong class="text-dark">Rp <?= number_format($impactTotal, 0, ',', '.') ?></strong>
                </span>
            </div>

            <?php if (empty($impact['impactData']) || $impactTotal == 0): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                    Belum ada data impact. Isi matriks Aset vs Kerentanan terlebih dahulu.
                </div>
            <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($impact['impactData'] ?? [] as $item): ?>
                        <?php
                        $name = $item['name'] ?? '';
                        $value = $item['impact'] ?? 0;
                        // dd($value);
                        $pct = $impactMax > 0 ? round(($value / $impactMax) * 100) : 0;
                        [$barColor, $badgeClass, $badgeLabel] = riskBadge($pct);
                        ?>
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <div class="d-flex align-items-center gap-2">
                                <span class="small fw-semibold"><?= esc($name) ?></span>
                                <span class="badge <?= $badgeClass ?> border fw-normal" style="font-size:10px">
                                    <?= $badgeLabel ?>
                                </span>
                            </div>
                            <span class="small fw-bold">Rp <?= number_format($value, 0, ',', '.') ?></span>
                        </div>
                        <div class="progress" style="height:10px; border-radius:6px">
                            <div class="progress-bar <?= $barColor ?>" style="width:<?= $pct ?>%"
                                role="progressbar" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100">
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- ══ TAB 2: Kepentingan Ancaman ════════════════════════════════ -->
        <div class="tab-pane fade p-4" id="pane-threat" role="tabpanel">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-semibold mb-0">Kepentingan Ancaman</h6>
                    <span class="text-muted small">Importance = Σ (Impact Kerentanan × Koefisien Ancaman)</span>
                </div>
                <span class="small text-muted">
                    Total: <strong class="text-dark">Rp <?= number_format($threatTotal, 0, ',', '.') ?></strong>
                </span>
            </div>

            <?php if (empty($threatImportance['threatImportance']) || $threatTotal == 0): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                    Belum ada data ancaman. Isi matriks Kerentanan vs Ancaman terlebih dahulu.
                </div>
            <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($threatImportance['threatImportance'] as $value):
                        $pct = $threatMax > 0 ? round(($value['importance'] / $threatMax) * 100) : 0;
                        [$barColor, $badgeClass, $badgeLabel] = riskBadge($pct);
                        ?>
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <div class="d-flex align-items-center gap-2">
                                <span class="small fw-semibold"><?= esc($value['name']) ?></span>
                                <span class="badge <?= $badgeClass ?> border fw-normal" style="font-size:10px">
                                    <?= $badgeLabel ?>
                                </span>
                            </div>
                            <span class="small fw-bold">Rp <?= number_format($value['importance'], 0, ',', '.') ?></span>
                        </div>
                        <div class="progress" style="height:10px; border-radius:6px">
                            <div class="progress-bar <?= $barColor ?>" style="width:<?= $pct ?>%"
                                role="progressbar" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100">
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- ══ TAB 3: Nilai Kontrol ═══════════════════════════════════════ -->
        <div class="tab-pane fade p-4" id="pane-control" role="tabpanel">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-semibold mb-0">Nilai Efektivitas Kontrol</h6>
                    <span class="text-muted small">Control Value = Σ (Kepentingan Ancaman × Efektivitas Kontrol)</span>
                </div>
                <span class="small text-muted">
                    Total: <strong class="text-dark">Rp <?= number_format($controlTotal, 0, ',', '.') ?></strong>
                </span>
            </div>

            <?php if (empty($controlValue) || $controlTotal == 0): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                    Belum ada data kontrol. Isi matriks Ancaman vs Kontrol terlebih dahulu.
                </div>
            <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($controlValue as $name => $value):
                        $pct = $controlMax > 0 ? round(($value / $controlMax) * 100) : 0;
                        [$barColor, $badgeClass, $badgeLabel] = riskBadge($pct);
                        ?>
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <div class="d-flex align-items-center gap-2">
                                <span class="small fw-semibold"><?= esc($name) ?></span>
                                <span class="badge <?= $badgeClass ?> border fw-normal" style="font-size:10px">
                                    <?= $badgeLabel ?>
                                </span>
                            </div>
                            <span class="small fw-bold">Rp <?= number_format($value, 0, ',', '.') ?></span>
                        </div>
                        <div class="progress" style="height:10px; border-radius:6px">
                            <div class="progress-bar <?= $barColor ?>" style="width:<?= $pct ?>%"
                                role="progressbar" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100">
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div><!-- /tab-content -->
</div><!-- /card -->


<!-- ══ Modal Simpan Analisis ═══════════════════════════════════════════════ -->
<div class="modal fade" id="modalSimpan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form method="post" action="<?= base_url('report/save-analysis') ?>">
                <?= csrf_field() ?>
                <div class="modal-header border-bottom-0 pb-0">
                    <h6 class="modal-title fw-semibold">
                        <i class="bi bi-save me-2 text-primary"></i>Simpan Analisis
                    </h6>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body pt-3">
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Nama Analisis <span class="text-danger">*</span></label>
                        <input type="text" name="analysis_name" class="form-control form-control-sm"
                            placeholder="Contoh: Analisis Risiko Q1 2026" required>
                    </div>
                    <div class="mb-1">
                        <label class="form-label small fw-medium">Tanggal Analisis</label>
                        <input type="date" name="analysis_date" class="form-control form-control-sm"
                            value="<?= date('Y-m-d') ?>">
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-sm btn-light px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary px-4">
                        <i class="bi bi-save me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $this->endSection(); ?>