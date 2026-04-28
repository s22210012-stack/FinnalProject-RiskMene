<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<!-- Welcome Section -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Welcome back, <?= session()->get('full_name') ?? session()->get('username') ?>! 👋</h4>
    </div>
    <div class="text-end">
        <small class="text-muted">
            <i class="bi bi-calendar-week"></i> <?= date('l, d F Y') ?>
        </small>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Asset</div>
                        <div class="stat-value"><?= number_format($totalAssets) ?></div>
                        <small class="text-muted">
                            <i class="bi bi-building"></i>Tangible:<?= $assetsByType['tangible'] ?>
                            Intangible:<?= $assetsByType['intangible'] ?>
                        </small>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-database"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Vulnerabilities</div>
                        <div class="stat-value"><?= number_format($totalVulnerabilities) ?></div>
                        <small class="text-muted">
                            <i class="bi bi-shield-exclamation"></i> Vulnerability points
                        </small>
                    </div>
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Threats</div>
                        <div class="stat-value"><?= number_format($totalThreats) ?></div>
                        <small class="text-muted">
                            <i class="bi bi-bug"></i> Threat agents
                        </small>
                    </div>
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-shield-x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Control</div>
                        <div class="stat-value"><?= number_format($totalControls) ?></div>
                        <small class="text-muted">
                            <i class="bi bi-check-circle"></i> Security controls
                        </small>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-shield-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Second Row Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Nilai Aset</div>
                        <div class="stat-value text-primary">$<?= number_format($totalValue, 2) ?></div>
                        <small class="text-muted">
                            <i class="bi bi-currency-dollar"></i> Total asset valuation
                        </small>
                    </div>
                    <div class="stat-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Analisis</div>
                        <div class="stat-value"><?= number_format($totalAnalyses) ?></div>
                        <small class="text-muted">
                            <i class="bi bi-files"></i> Risk analysis performed
                        </small>
                    </div>
                    <div class="stat-icon bg-secondary bg-opacity-10 text-secondary">
                        <i class="bi bi-graph-up"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Risk Level</div>
                        <div class="stat-value" id="riskLevel">-</div>
                        <small class="text-muted">
                            <i class="bi bi-activity"></i> Current risk status
                        </small>
                    </div>
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-speedometer"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart and Quick Actions -->
<div class="row g-4 mb-4">
    <div class="col-md-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-bar-chart-steps text-primary"></i> Risk Distribution by Asset Type
                </h6>
            </div>
            <div class="chart-container">
                <canvas id="assetChart"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-md-5">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-lightning-charge text-warning"></i> Quick Actions
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?= base_url('assets/create') ?>" class="btn btn-danger">
                        <i class="bi bi-plus-circle"></i> Tambah Aset Baru
                    </a>
                    <a href="<?= base_url('matrix/asset-vulnerability') ?>" class="btn btn-outline-warning">
                        <i class="bi bi-grid-3x3-gap-fill"></i> Buat Matriks Risiko
                    </a>
                    <a href="<?= base_url('report/full-analysis') ?>" class="btn btn-outline-dark">
                        <i class="bi bi-calculator"></i> Hitung Analisis Risiko
                    </a>
                    <a href="<?= base_url('report/history') ?>" class="btn btn-outline-success">
                        <i class="bi bi-clock-history"></i> Lihat Riwayat Analisis
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Analysis History -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">
            <i class="bi bi-clock-history text-info"></i> Recent Risk Analysis
        </h6>
        <a href="<?= base_url('report/history') ?>" class="btn btn-sm btn-link">View All →</a>
    </div>
    <div class="card-body">
        <?php if (!empty($recentAnalyses)): ?>
            <div class="table-responsive">
                <table class="table table-custom table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Analysis Name</th>
                            <th>Analysis Date</th>
                            <th>Created By</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentAnalyses as $analysis): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($analysis['analysis_name']) ?></td>
                                <td><?= date('d M Y', strtotime($analysis['analysis_date'])) ?></td>
                                <td><?= $analysis['creator'] ?? '-' ?></td>
                                <td>
                                    <?php
                                    $impactData = json_decode($analysis['impact_json'] ?? '{}', true);
                            $maxImpact = !empty($impactData) ? max($impactData) : 0;
                            if ($maxImpact > 50000000):
                                $badge = 'danger';
                                $text = 'High Risk';
                            elseif ($maxImpact > 10000000):
                                $badge = 'warning';
                                $text = 'Medium Risk';
                            else:
                                $badge = 'success';
                                $text = 'Low Risk';
                            endif;
                            ?>
                                    <span class="badge bg-<?= $badge ?> bg-opacity-10 text-<?= $badge ?> px-3 py-1">
                                        <?= $text ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= base_url('report/view/' . $analysis['id']) ?>" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted"></i>
                <p class="text-muted mt-2">Belum ada analisis risiko yang dilakukan</p>
                <a href="<?= base_url('report/full-analysis') ?>" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle"></i> Buat Analisis Baru
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Asset Distribution Chart
    const ctx = document.getElementById('assetChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Tangible Assets (<?= $assetsByType['tangible'] ?>)', 
                     'Intangible Assets (<?= $assetsByType['intangible'] ?>)'],
            datasets: [{
                data: [<?= $assetsByType['tangible'] ?>, <?= $assetsByType['intangible'] ?>],
                backgroundColor: ['#ba1f1f', '#575757'],
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        font: { size: 12 }
                    }
                }
            }
        }
    });
    
    // Calculate risk level based on total value
    const totalValue = <?= $totalValue ?>;
    let riskLevel = '';
    let riskColor = '';
    
    if (totalValue > 50000000) {
        riskLevel = 'High';
        riskColor = 'danger';
    } else if (totalValue > 10000000) {
        riskLevel = 'Medium';
        riskColor = 'warning';
    } else {
        riskLevel = 'Low';
        riskColor = 'success';
    }
    
    document.getElementById('riskLevel').innerHTML = `
        <span class="badge bg-${riskColor} bg-opacity-15 text-white fs-6 px-3 py-2">
            ${riskLevel} Risk
        </span>
    `;
</script>
<?= $this->endSection() ?>