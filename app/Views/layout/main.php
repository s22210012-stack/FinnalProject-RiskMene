<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Risk Analysis System' ?> — RAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --sidebar-w: 260px;
            --primary: #b91f1f;
            --primary-dark: #9e1616;
            --secondary: #be4848;
            --success: #10b981;
            --danger: #9b1111;
            --warning: #f59e0b;
            --info: #e25959;
            --dark: #022c22;
            --light: #f8fafc;
        }
        body { 
            background: #f1f5f9; 
            font-family: 'Inter', 'Segoe UI', sans-serif;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-w);
            height: 100vh;
            background: #9e1616;
            position: fixed;
            top: 0; left: 0;
            z-index: 200;
            display: flex;
            flex-direction: column;
            transition: transform .3s ease;
            overflow: hidden;
        }

        .sidebar nav {
            flex: 1;
            overflow-y: auto;
        }

        .sidebar nav::-webkit-scrollbar {
            width: 5px;
        }
        .sidebar nav::-webkit-scrollbar-thumb {
            background: #898989;
            border-radius: 10px;
        }

        .sidebar-brand {
            padding: 24px 20px 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        }
        .sidebar-brand h5 {
            color: #ffffff;
            font-weight: 700;
            margin: 0;
            font-size: 1.1rem;
        }
        .sidebar-brand small { 
            color: #ffffff; 
            font-size: .7rem;
        }
        .nav-section {
            padding: 16px 20px 8px;
            color: #ffffff;
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
        }
        .sidebar .nav-link {
            color: #ffffff;
            padding: 10px 20px;
            border-radius: 10px;
            margin: 2px 12px;
            font-size: .85rem;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all .2s;
        }
        .sidebar .nav-link:hover { 
            background: rgb(156, 57, 57); 
            color: #ffffff; 
        }
        .sidebar .nav-link.active { 
            background: var(--primary); 
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0);
        }
        .sidebar .nav-link i { 
            width: 20px; 
            font-size: 1.1rem; 
        }

        /* Main Content */
        .main-wrap { 
            margin-left: var(--sidebar-w); 
            min-height: 100vh; 
        }
        .topbar {
            background: #9f9f9f;
            padding: 12px 28px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 3px rgba(0,0,0,.05);
        }
        .topbar .page-title {
            font-weight: 700;
            color: var(--dark);
            font-size: 1.25rem;
            margin: 0;
        }
        .content-area { 
            padding: 28px; 
        }

        /* Cards */
        .stat-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e5e7eb; /* garis tipis biar terlihat */
            box-shadow: 20px #000000; /* shadow halus */
            transition: all 0.3s ease;
        }

        /* efek hover biar lebih hidup */
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 1000px 1000px rgba(0,0,0,0.08);
        }
        
        /* BIAR CARD LEBIH KELIHATAN DI BACKGROUND PUTIH */
        body {
            background: #e8e5e5; /* abu muda (SUDAH ADA, pastikan tetap) */
        }

        /* padding biar tidak mepet */
        .stat-card .card-body {
            padding: 18px;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 500px 500px rgba(0,0,0,.1);
        }
        .stat-card .card-body {
            padding: 20px;
        }
        .stat-icon {
            width: 20px;
            height: 20px;
            border-radius: 17px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }
        .stat-value {
            font-size: 1.9rem;
            font-weight: 650;
            margin: 20;
            line-height: 1.5;
        }
        .stat-label {
            color: #000000;
            font-size: .8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .05em;
        }

        /* Tables */
        .table-custom {
            border-radius: 12px;
            overflow: hidden;
        }
        .table-custom th {
            background: #f8fafc;
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: #8b8b64;
            padding: 14px 16px;
            border-bottom: 1px solid #e2e8f0;
        }
        .table-custom td {
            font-size: .85rem;
            padding: 12px 16px;
            vertical-align: middle;
        }

        /* Badges */
        .badge-risk-high { background: #dc2626; color: white; }
        .badge-risk-medium { background: #f59e0b; color: white; }
        .badge-risk-low { background: #10b981; color: white; }

        /* SAMAKAN TINGGI SEMUA CARD */
        .stat-card {
            height: 100%;
        }

        /* PAKSA ISI CARD RAPI */
        .stat-card .card-body {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }

        /* BAGIAN ATAS (judul + angka) */
        .stat-label {
            min-height: 20px;
        }

        /* ANGKA */
        .stat-value {
            margin: 5px 0;
        }

        /* TEXT BAWAH DI POSISI SAMA */
        .stat-card small {
            margin-top: auto;
            display: block;
        }

        .stat-card {
            border-radius: 12px;
            border: 1px solid #e5e7eb;
        }

        .btn-primary {
            --bs-btn-bg: #bd1728 !important;
            --bs-btn-border-color: #bc0d1f !important;
        }

        .text-primary {
            color: #c11324 !important;
        }

        .chart-container {
            width:250px;
            height:250px;
            margin:20px auto 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-wrap { margin-left: 0; }
            .content-area { padding: 16px; }
            .stat-value { font-size: 1.4rem; }
        }
    </style>
    <?= $this->renderSection('styles') ?>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="d-flex align-items-center gap-2">
            <div style="background:linear-gradient(135deg, var(--primary), var(--secondary));padding:8px 12px;border-radius:12px">
                <i class="bi bi-shield-lock-fill text-white"></i>
            </div>
            <div>
                <h5>Risk Analysis</h5>
                <small>Security Management System</small>
            </div>
        </div>
    </div>

    <nav class="flex-grow-1 py-3 overflow-auto">
        <div class="nav-section">Main Menu</div>
        <a href="<?= base_url('dashboard') ?>" class="nav-link <?= uri_string() === 'dashboard' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        
        <div class="nav-section">Data Master</div>
        <a href="<?= base_url('assets') ?>" class="nav-link <?= str_contains(uri_string(), 'assets') ? 'active' : '' ?>">
            <i class="bi bi-database"></i> Asset
        </a>
        <a href="<?= base_url('vulnerabilities') ?>" class="nav-link <?= str_contains(uri_string(), 'vulnerabilities') ? 'active' : '' ?>">
            <i class="bi bi-exclamation-triangle"></i> Vulnerability
        </a>
        <a href="<?= base_url('threats') ?>" class="nav-link <?= str_contains(uri_string(), 'threats') ? 'active' : '' ?>">
            <i class="bi bi-bug"></i> Threat
        </a>
        <a href="<?= base_url('controls') ?>" class="nav-link <?= str_contains(uri_string(), 'controls') ? 'active' : '' ?>">
            <i class="bi bi-shield-check"></i> Control
        </a>

        <div class="nav-section">Risk Matrix</div>
        <a href="<?= base_url('matrix/asset-vulnerability') ?>" class="nav-link">
            <i class="bi bi-grid-3x3-gap-fill"></i> Asset vs Vulnerability
        </a>
        <a href="<?= base_url('matrix/vulnerability-threat') ?>" class="nav-link">
            <i class="bi bi-arrow-left-right"></i> Vulnerability vs Threat
        </a>
        <a href="<?= base_url('matrix/threat-control') ?>" class="nav-link">
            <i class="bi bi-shield-shaded"></i> Threat vs Control
        </a>

        <div class="nav-section">Analysis & Report</div>
        <a href="<?= base_url('report/full-analysis') ?>" class="nav-link">
            <i class="bi bi-calculator"></i> Full Analysis
        </a>
        <a href="<?= base_url('report/history') ?>" class="nav-link">
            <i class="bi bi-clock-history"></i> History
        </a>
    </nav>

    <!-- User Profile -->
    <div class="p-3 border-top" style="border-color:rgb(255, 255, 255)!important">
        <div class="d-flex align-items-center gap-2 mb-3">
            <div style="background:#334155;border-radius:50%;width:36px;height:36px;
                        display:flex;align-items:center;justify-content:center">
                <i class="bi bi-person-fill text-white" style="font-size:1rem"></i>
            </div>
            <div>
                <div style="color:#ffffff;font-size:.85rem;font-weight:600">
                    <?= session()->get('full_name') ?? session()->get('username') ?>
                </div>
                <div style="color:#ffffff;font-size:.7rem;text-transform:capitalize">
                    <?= session()->get('role') ?? 'Analyst' ?>
                </div>
            </div>
        </div>
        <a href="<?= base_url('logout') ?>" class="btn btn-sm btn-outline-light w-100" style="font-size:.75rem">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</div>

<!-- Main Content -->
<div class="main-wrap">
    <div class="content-area">
        <?= $this->renderSection('content') ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('toggleSidebar')?.addEventListener('click', () => {
        document.getElementById('sidebar').classList.toggle('show');
    });
</script>
<?= $this->renderSection('scripts') ?>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // 🔥 FIX 1: bersihkan jika modal sudah terlanjur stuck
    document.body.classList.remove('modal-open');
    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());

    // 🔥 FIX 2: normal handling saat modal ditutup
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('hidden.bs.modal', function () {
            document.body.classList.remove('modal-open');
            document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
        });
    });

});
</script>

</body>
</html>
