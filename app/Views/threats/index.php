<?php $this->extend('layout/main'); ?>
<?php $this->section('content'); ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="fw-semibold">Manajemen Threats</h4>
    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalAncaman">
        + Tambah Threat
    </button>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-bordered mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Frekuensi</th>
                    <th>Likelihood</th>
                    <th>Impact</th>
                    <th>Score</th>
                    <th>Level</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($threats as $i => $t): ?>
                <tr>
                    <td><?= $i+1 ?></td>
                    <td><?= esc($t['name']) ?></td>
                    <td><?= esc($t['category']) ?></td>
                    <td><?= esc($t['frequency']) ?></td>
                    <td><?= esc($t['likelihood']) ?></td>
                    <td><?= esc($t['impact']) ?></td>
                    <td><?= esc($t['risk_score']) ?></td>

                    <td>
                        <?php
                        if ($t['risk_level'] == 'Low') {
                            echo '<span class="badge bg-success">Low</span>';
                        } elseif ($t['risk_level'] == 'Medium') {
                            echo '<span class="badge bg-warning">Medium</span>';
                        } elseif ($t['risk_level'] == 'High') {
                            echo '<span class="badge bg-danger">High</span>';
                        } else {
                            echo '<span class="badge bg-dark">Critical</span>';
                        }
                        ?>
                    </td>

                    <td>
                        <a href="<?= base_url('threats/delete/'.$t['id']) ?>" class="btn btn-sm btn-danger">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<hr class="my-4">

<h5 class="fw-semibold mb-3">Risk Matrix (Likelihood × Impact)</h5>

<?php
$matrix = [];
for ($l = 1; $l <= 5; $l++) {
    for ($i = 1; $i <= 5; $i++) {
        $matrix[$l][$i] = 0;
    }
}

foreach ($threats as $t) {
    $l = (int)$t['likelihood'];
    $i = (int)$t['impact'];

    if ($l >= 1 && $l <= 5 && $i >= 1 && $i <= 5) {
        $matrix[$l][$i]++;
    }
}

function cellColor($l, $i) {
    $score = $l * $i;
    if ($score <= 5) return 'bg-success text-white';
    if ($score <= 10) return 'bg-warning text-dark';
    if ($score <= 15) return 'bg-danger text-white';
    return 'bg-dark text-white';
}
?>

<table class="table table-bordered text-center">
    <thead class="table-light">
        <tr>
            <th>Likelihood \ Impact</th>
            <th>1</th><th>2</th><th>3</th><th>4</th><th>5</th>
        </tr>
    </thead>
    <tbody>
        <?php for ($l = 5; $l >= 1; $l--): ?>
        <tr>
            <td><?= $l ?></td>
            <?php for ($i = 1; $i <= 5; $i++): ?>
            <td class="<?= cellColor($l, $i) ?>">
                <?= $matrix[$l][$i] ?: '' ?>
            </td>
            <?php endfor; ?>
        </tr>
        <?php endfor; ?>
    </tbody>
</table>

<!-- ================= MODAL ================= -->
<div class="modal fade" id="modalAncaman">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="<?= base_url('threats/store') ?>">
                <?= csrf_field() ?>

                <div class="modal-header">
                    <h5>Tambah Threat</h5>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Kategori</label>
                        <select name="category" class="form-control">
                            <option value="technical">Technical</option>
                            <option value="process">Process</option>
                            <option value="people">People</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Vulnerability</label>
                        <select name="vulnerability_ids[]" class="form-control" multiple required>
    <?php foreach ($vulnerabilities as $v): ?>
        <option value="<?= $v['id'] ?>">
            <?= esc($v['name']) ?>
        </option>
    <?php endforeach; ?>
</select>
<small class="text-muted">Bisa pilih lebih dari satu (CTRL / SHIFT)</small>
                    </div>

                    <div class="mb-3">
                        <label>Frekuensi</label>
                        <select name="frequency" class="form-control">
                            <option value="low">Rendah</option>
                            <option value="medium">Sedang</option>
                            <option value="high">Tinggi</option>
                        </select>
                    </div>

                    <!-- ✅ FIX: hanya satu input -->
                    <div class="mb-3">
                        <label>Likelihood (1-5)</label>
                        <select name="likelihood" id="likelihood" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Impact (1-5)</label>
                        <select name="impact" id="impact" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Risk Score</label>
                        <input type="text" id="riskPreview" class="form-control" readonly>
                    </div>


                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">Simpan</button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('change', function () {
    let l = document.getElementById('likelihood').value;
    let i = document.getElementById('impact').value;

    if (l && i) {
        document.getElementById('riskPreview').value = l * i;
    }
});
</script>

<?php $this->endSection(); ?>