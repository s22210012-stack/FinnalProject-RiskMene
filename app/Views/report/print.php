<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Analisis Risiko – <?= esc($result['analysis_name']) ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 12px;
            color: #1a1a2e;
            background: #f5f5f5;
        }

        /* ── Print button (hanya tampil di layar) ── */
        .print-toolbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            background: #1a1a2e;
            color: #fff;
            padding: 10px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 999;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        .print-toolbar .title {
            font-size: 13px;
            font-weight: 600;
            opacity: 0.9;
        }
        .print-toolbar .actions {
            display: flex;
            gap: 8px;
        }
        .btn-print {
            background: #bf1515;
            color: #fff;
            border: none;
            padding: 6px 18px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .btn-back {
            background: transparent;
            color: #fff;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 6px 14px;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .btn-back:hover { background: rgba(255,255,255,0.1); color: #fff; }

        /* ── Paper ── */
        .paper {
            max-width: 794px;
            margin: 72px auto 40px;
            background: #fff;
            padding: 48px 56px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
        }

        /* ── Header dokumen ── */
        .doc-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 3px solid #1a1a2e;
            padding-bottom: 16px;
            margin-bottom: 24px;
        }
        .doc-header .brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .doc-header .brand-icon {
            width: 36px; height: 36px;
            background: #1a1a2e;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            font-size: 16px;
        }
        .doc-header .brand-text h1 {
            font-size: 16px;
            font-weight: 700;
            color: #1a1a2e;
        }
        .doc-header .brand-text p {
            font-size: 10px;
            color: #6b6b80;
            margin-top: 2px;
        }
        .doc-header .meta {
            text-align: right;
            font-size: 10px;
            color: #6b6b80;
            line-height: 1.8;
        }
        .doc-header .meta strong {
            color: #1a1a2e;
            font-size: 11px;
        }

        /* ── Info analisis ── */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1px;
            background: #e8e8e8;
            border: 1px solid #e8e8e8;
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 28px;
        }
        .info-cell {
            background: #fff;
            padding: 12px 16px;
        }
        .info-cell .lbl {
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #6b6b80;
            margin-bottom: 4px;
        }
        .info-cell .val {
            font-size: 13px;
            font-weight: 600;
            color: #1a1a2e;
        }

        /* ── Risk Level badge ── */
        .risk-low    { color: #0f5132; background: #d1e7dd; border: 1px solid #a3cfbb; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; display: inline-block; }
        .risk-medium { color: #664d03; background: #fff3cd; border: 1px solid #ffe69c; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; display: inline-block; }
        .risk-high   { color: #842029; background: #f8d7da; border: 1px solid #f1aeb5; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; display: inline-block; }

        /* ── Section ── */
        .section {
            margin-bottom: 28px;
        }
        .section-title {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #1a1a2e;
            margin-bottom: 10px;
            padding-bottom: 6px;
            border-bottom: 1px solid #e8e8e8;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .section-title .dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .dot-warning { background: #ffc107; }
        .dot-danger  { background: #dc3545; }
        .dot-success { background: #198754; }

        /* ── Table ── */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11.5px;
        }
        thead tr {
            background: #f8f9fa;
        }
        th {
            padding: 8px 10px;
            text-align: left;
            font-weight: 600;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6b6b80;
            border-bottom: 2px solid #e8e8e8;
        }
        td {
            padding: 8px 10px;
            border-bottom: 1px solid #f0f0f0;
            color: #2c2c3e;
        }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fafafa; }
        .td-num { font-weight: 600; }
        .td-impact { color: #dc3545; font-weight: 700; }
        .td-threat { color: #e67e22; font-weight: 700; }
        .td-control { color: #198754; font-weight: 700; }

        /* Progress bar dalam tabel */
        .bar-wrap {
            background: #f0f0f0;
            border-radius: 4px;
            height: 6px;
            min-width: 80px;
            overflow: hidden;
        }
        .bar-fill {
            height: 100%;
            border-radius: 4px;
        }
        .bar-danger  { background: #dc3545; }
        .bar-warning { background: #ffc107; }
        .bar-success { background: #198754; }

        /* Badge level */
        .lvl { font-size: 9px; font-weight: 700; padding: 2px 7px; border-radius: 10px; white-space: nowrap; }
        .lvl-high   { background: #f8d7da; color: #842029; }
        .lvl-medium { background: #fff3cd; color: #664d03; }
        .lvl-low    { background: #d1e7dd; color: #0f5132; }

        /* ── Footer ── */
        .doc-footer {
            margin-top: 36px;
            padding-top: 14px;
            border-top: 1px solid #e8e8e8;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 10px;
            color: #9999aa;
        }

        /* ── Print styles ── */
        @media print {
            @page {
                size: A4;
                margin: 16mm 16mm 16mm 16mm;
            }
            body { background: #fff; font-size: 11px; }
            .print-toolbar { display: none !important; }
            .paper {
                margin: 0;
                padding: 0;
                box-shadow: none;
                max-width: 100%;
            }
            .section { page-break-inside: avoid; }
            table { page-break-inside: auto; }
            tr { page-break-inside: avoid; }
        }
    </style>
</head>
<body>

<!-- Toolbar (hanya di layar) -->
<div class="print-toolbar">
    <span class="title">📄 Preview Laporan — <?= esc($result['analysis_name']) ?></span>
    <div class="actions">
        <a href="<?= base_url('report/view/' . $result['id']) ?>" class="btn-back">← Kembali</a>
        <button class="btn-print" onclick="window.print()">🖨️ Print / Simpan PDF</button>
    </div>
</div>

<!-- Paper -->
<div class="paper">

    <!-- Header Dokumen -->
    <div class="doc-header">
        <div class="brand">
            <div class="brand-icon">🛡</div>
            <div class="brand-text">
                <h1>Laporan Analisis Risiko</h1>
                <p>Risk Analysis & Security Management System</p>
            </div>
        </div>
        <div class="meta">
            <div>Dicetak: <strong><?= date('d M Y, H:i') ?> WIB</strong></div>
            <div>Oleh: <strong><?= esc($result['creator'] ?? 'Administrator') ?></strong></div>
        </div>
    </div>

    <?php
    // ── Pre-process ──────────────────────────────────────────────
    $impactMax   = !empty($impact) ? max(array_column($impact, 'impact')) : 1;
    $threatMax   = !empty($threatImportance) ? max(array_column($threatImportance, 'importance')) : 1;
    $controlMax  = !empty($controlValue) ? max(array_column($controlValue, 'value')) : 1;

    $impactTotal  = array_sum(array_column($impact, 'impact'));
    $threatTotal  = array_sum(array_column($threatImportance, 'importance'));
    $controlTotal = array_sum(array_column($controlValue, 'value'));

    $avgThreat = $threatTotal / max(count($threatImportance), 1);
    if ($avgThreat >= 75) {
        $riskLabel = 'High Risk';
        $riskClass = 'risk-high';
    } elseif ($avgThreat >= 30) {
        $riskLabel = 'Medium Risk';
        $riskClass = 'risk-medium';
    } else {
        $riskLabel = 'Low Risk';
        $riskClass = 'risk-low';
    }

    function lvlBadge($pct)
    {
        if ($pct >= 75) {
            return ['bar-danger',  'lvl-high',   'Tinggi'];
        }
        if ($pct >= 40) {
            return ['bar-warning', 'lvl-medium', 'Sedang'];
        }
        return              ['bar-success', 'lvl-low',    'Rendah'];
    }
    ?>

    <!-- Info Grid -->
    <div class="info-grid">
        <div class="info-cell">
            <div class="lbl">Nama Analisis</div>
            <div class="val"><?= esc($result['analysis_name']) ?></div>
        </div>
        <div class="info-cell">
            <div class="lbl">Tanggal Analisis</div>
            <div class="val"><?= date('d M Y', strtotime($result['analysis_date'])) ?></div>
        </div>
        <div class="info-cell">
            <div class="lbl">Dibuat Pada</div>
            <div class="val"><?= date('d M Y', strtotime($result['created_at'])) ?></div>
        </div>
        <div class="info-cell">
            <div class="lbl">Risk Level</div>
            <div class="val"><span class="<?= $riskClass ?>"><?= $riskLabel ?></span></div>
        </div>
    </div>

    <!-- 1. Impact per Kerentanan -->
    <div class="section">
        <div class="section-title">
            <span class="dot dot-warning"></span>
            Impact per Vulnerabilities
            <span style="margin-left:auto; font-size:10px; font-weight:400; color:#6b6b80; text-transform:none; letter-spacing:0">
                Total: Rp <?= number_format($impactTotal, 0, ',', '.') ?>
            </span>
        </div>
        <table>
            <thead>
                <tr>
                    <th style="width:32px">#</th>
                    <th>Vulnerabilities</th>
                    <th>Kategori</th>
                    <th style="width:140px">Impact (Rp)</th>
                    <th style="width:100px">Level</th>
                    <th style="width:100px">Proporsi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($impact as $i => $row):
                    $pct = $impactMax > 0 ? round(($row['impact'] / $impactMax) * 100) : 0;
                    [$barClass, $lvlClass, $lvlLabel] = lvlBadge($pct);
                    ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td class="td-num"><?= esc($row['vulnerability'] ?? $row['name'] ?? '-') ?></td>
                    <td><?= esc($row['category'] ?? '-') ?></td>
                    <td class="td-impact">Rp <?= number_format($row['impact'], 0, ',', '.') ?></td>
                    <td><span class="lvl <?= $lvlClass ?>"><?= $lvlLabel ?></span></td>
                    <td>
                        <div class="bar-wrap">
                            <div class="bar-fill <?= $barClass ?>" style="width:<?= $pct ?>%"></div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- 2. Kepentingan Ancaman -->
    <div class="section">
        <div class="section-title">
            <span class="dot dot-danger"></span>
            Kepentingan Threats
            <span style="margin-left:auto; font-size:10px; font-weight:400; color:#6b6b80; text-transform:none; letter-spacing:0">
                Total: Rp <?= number_format($threatTotal, 0, ',', '.') ?>
            </span>
        </div>
        <table>
            <thead>
                <tr>
                    <th style="width:32px">#</th>
                    <th>Threats</th>
                    <th>Kategori</th>
                    <th style="width:140px">Importance (Rp)</th>
                    <th style="width:100px">Level</th>
                    <th style="width:100px">Proporsi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($threatImportance as $i => $row):
                    $pct = $threatMax > 0 ? round(($row['importance'] / $threatMax) * 100) : 0;
                    [$barClass, $lvlClass, $lvlLabel] = lvlBadge($pct);
                    ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td class="td-num"><?= esc($row['name']) ?></td>
                    <td><?= esc($row['category'] ?? '-') ?></td>
                    <td class="td-threat">Rp <?= number_format($row['importance'], 0, ',', '.') ?></td>
                    <td><span class="lvl <?= $lvlClass ?>"><?= $lvlLabel ?></span></td>
                    <td>
                        <div class="bar-wrap">
                            <div class="bar-fill <?= $barClass ?>" style="width:<?= $pct ?>%"></div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- 3. Nilai Kontrol -->
    <div class="section">
        <div class="section-title">
            <span class="dot dot-success"></span>
            Nilai Efektivitas Control
            <span style="margin-left:auto; font-size:10px; font-weight:400; color:#6b6b80; text-transform:none; letter-spacing:0">
                Total: Rp <?= number_format($controlTotal, 0, ',', '.') ?>
            </span>
        </div>
        <table>
            <thead>
                <tr>
                    <th style="width:32px">#</th>
                    <th>Control</th>
                    <th>Kategori</th>
                    <th style="width:140px">Value (Rp)</th>
                    <th style="width:100px">Level</th>
                    <th style="width:100px">Proporsi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($controlValue as $i => $row):
                    $pct = $controlMax > 0 ? round(($row['value'] / $controlMax) * 100) : 0;
                    [$barClass, $lvlClass, $lvlLabel] = lvlBadge($pct);
                    ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td class="td-num"><?= esc($row['name']) ?></td>
                    <td><?= esc($row['category'] ?? '-') ?></td>
                    <td class="td-control">Rp <?= number_format($row['value'], 0, ',', '.') ?></td>
                    <td><span class="lvl <?= $lvlClass ?>"><?= $lvlLabel ?></span></td>
                    <td>
                        <div class="bar-wrap">
                            <div class="bar-fill <?= $barClass ?>" style="width:<?= $pct ?>%"></div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Footer dokumen -->
    <div class="doc-footer">
        <span>Risk Analysis & Security Management System</span>
        <span>Dicetak <?= date('d M Y H:i') ?> — <?= esc($result['analysis_name']) ?></span>
    </div>

</div><!-- /paper -->

</body>
</html>