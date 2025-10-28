<?php
// Ambil semua kriteria
$kriteria = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id ASC");
$list_kriteria = [];
$bobot = [];

while ($k = mysqli_fetch_assoc($kriteria)) {
    $list_kriteria[] = $k;
    $bobot[$k['id']] = $k['bobot'];
}

// Ambil semua karyawan
$karyawan = mysqli_query($conn, "SELECT * FROM karyawan ORDER BY nama ASC");

// Ambil semua nilai
$data_nilai = [];
$max = []; // untuk normalisasi (benefit)
$min = []; // untuk normalisasi (cost)

foreach ($list_kriteria as $k) {
    $id_k = $k['id'];
    $max[$id_k] = 0;
    $min[$id_k] = 100;
}

while ($kar = mysqli_fetch_assoc($karyawan)) {
    $id_karyawan = $kar['id'];
    $data_nilai[$id_karyawan] = [
        'nama' => $kar['nama'],
        'nip' => $kar['nip'],
        'nilai' => [],
        'normalisasi' => [],
        'total' => 0
    ];

    foreach ($list_kriteria as $k) {
        $id_kriteria = $k['id'];
        $tipe = $k['tipe'];
        $cek = mysqli_query($conn, "SELECT nilai FROM nilai WHERE id_karyawan = '$id_karyawan' AND id_kriteria = '$id_kriteria'");
        $n = mysqli_fetch_assoc($cek);
        $val = $n['nilai'] ?? 0;

        $data_nilai[$id_karyawan]['nilai'][$id_kriteria] = $val;

        // Cari max/min untuk normalisasi
        if ($tipe == 'benefit') {
            if ($val > $max[$id_kriteria]) $max[$id_kriteria] = $val;
        } else {
            if ($val < $min[$id_kriteria]) $min[$id_kriteria] = $val;
        }
    }
}

// Hitung normalisasi & total nilai SAW
foreach ($data_nilai as $id_karyawan => &$d) {
    $total = 0;
    foreach ($list_kriteria as $k) {
        $id_kriteria = $k['id'];
        $tipe = $k['tipe'];
        $nilai_asli = $d['nilai'][$id_kriteria];

        if ($tipe == 'benefit') {
            $norm = $max[$id_kriteria] > 0 ? $nilai_asli / $max[$id_kriteria] : 0;
        } else {
            $norm = $min[$id_kriteria] > 0 ? $min[$id_kriteria] / $nilai_asli : 0;
        }

        $d['normalisasi'][$id_kriteria] = $norm;
        $total += $norm * $bobot[$id_kriteria];
    }
    $d['total'] = $total;
}

// Urutkan berdasarkan total
usort($data_nilai, function ($a, $b) {
    return $b['total'] <=> $a['total'];
});
?>


<div class="container-fluid">
    <!-- Tombol Lakukan Proses SAW -->
    <div class="mb-3">
        <button id="btnProsesSAW" class="btn btn-success">
            <span id="btnText">Lakukan Proses SAW</span>
            <span id="btnLoading" class="spinner-border spinner-border-sm d-none ms-2" role="status"
                aria-hidden="true"></span>
        </button>
    </div>

    <div class="row" id="hasil-saw" style="display: none;">
        <div class="col-lg-12 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="card-body">
                    <h5 class="card-title fw-semibold mb-3">Hasil Akhir Metode SAW</h5>
                    <!-- Tombol Export Excel -->
                    <div class="d-flex justify-content-end mb-3">
                        <a href="export_excel.php" target="_blank" class="btn btn-outline-success">
                            📥 Export ke Excel
                        </a>
                    </div>

                    <div id="step-1">
                        <!-- Tabel Awal -->
                        <h6>1. Tabel Nilai Awal</h6>
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Nama</th>
                                        <?php foreach ($list_kriteria as $k): ?>
                                        <th><?= $k['nama_kriteria']; ?></th>
                                        <?php endforeach; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($data_nilai as $d): ?>
                                    <tr>
                                        <td><?= $d['nama']; ?></td>
                                        <?php foreach ($list_kriteria as $k): ?>
                                        <td><?= $d['nilai'][$k['id']]; ?></td>
                                        <?php endforeach; ?>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center">
                            <button class="btn btn-outline-primary" onclick="showStep(2)">
                                Lanjut ⬇️
                            </button>
                        </div>
                    </div>

                    <div id="step-2" style="display: none;">
                        <!-- Tabel Normalisasi -->
                        <h6>2. Normalisasi</h6>
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Nama</th>
                                        <?php foreach ($list_kriteria as $k): ?>
                                        <th><?= $k['nama_kriteria']; ?></th>
                                        <?php endforeach; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($data_nilai as $d): ?>
                                    <tr>
                                        <td><?= $d['nama']; ?></td>
                                        <?php foreach ($list_kriteria as $k): ?>
                                        <td><?= number_format($d['normalisasi'][$k['id']], 4); ?></td>
                                        <?php endforeach; ?>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center">
                            <button class="btn btn-outline-primary" onclick="showStep(3)">
                                Lanjut ⬇️
                            </button>
                        </div>
                    </div>

                    <div id="step-3" style="display: none;">
                        <!-- Bobot -->
                        <h6 class="mt-4 mb-3">3. Bobot Kriteria</h6>
                        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3">
                            <?php foreach ($list_kriteria as $k): ?>
                            <div class="col">
                                <div class="card h-100 shadow-sm">
                                    <div class="card-body d-flex flex-column justify-content-between">
                                        <h6 class="text-uppercase fw-bold"><?= strtoupper($k['nama_kriteria']); ?></h6>
                                        <p class="mb-1">Bobot:
                                            <span class="badge bg-success"><?= number_format($k['bobot'], 4); ?></span>
                                        </p>
                                        <p class="mb-0">Tipe:
                                            <span
                                                class="badge bg-<?= $k['tipe'] == 'benefit' ? 'primary' : 'danger'; ?>">
                                                <?= ucfirst($k['tipe']); ?>
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="text-center">
                            <button class="btn btn-outline-primary" onclick="showStep(4)">
                                Lanjut ⬇️
                            </button>
                        </div>
                    </div>

                    <div id="step-4" style="display: none;">
                        <!-- Tabel Perhitungan Akhir -->
                        <h6>4. Hasil Akhir (Normalisasi × Bobot)</h6>
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Nama</th>
                                        <?php foreach ($list_kriteria as $k): ?>
                                        <th><?= $k['nama_kriteria']; ?></th>
                                        <?php endforeach; ?>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($data_nilai as $d): ?>
                                    <tr>
                                        <td><?= $d['nama']; ?></td>
                                        <?php foreach ($list_kriteria as $k): ?>
                                        <td><?= number_format($d['normalisasi'][$k['id']] * $bobot[$k['id']], 4); ?>
                                        </td>
                                        <?php endforeach; ?>
                                        <td><strong><?= number_format($d['total'], 4); ?></strong></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center">
                            <button class="btn btn-outline-primary" onclick="showStep(5)">
                                Lanjut ⬇️
                            </button>
                        </div>
                    </div>

                    <div id="step-5" style="display: none;">
                        <!-- Ranking -->
                        <h6 class="mt-4 mb-3">5. Ranking Karyawan</h6>
                        <div class="row">
                            <?php
                            $medali = ['🥇', '🥈', '🥉'];
                            $i = 0;
                            foreach ($data_nilai as $d):
                            ?>
                            <div class="col-md-4 mb-3">
                                <div
                                    class="card border-<?= $i == 0 ? 'warning' : ($i == 1 ? 'secondary' : ($i == 2 ? 'info' : 'light')); ?> shadow-sm">
                                    <div class="card-body">
                                        <h5 class="card-title mb-1">
                                            <?= $medali[$i] ?? '🏅'; ?> <?= $d['nama']; ?>
                                        </h5>
                                        <p class="mb-0">NIP: <?= $d['nip']; ?></p>
                                        <p class="fw-semibold text-success mb-0">Total:
                                            <?= number_format($d['total'], 4); ?></p>
                                    </div>
                                </div>
                            </div>
                            <?php $i++;
                            endforeach; ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>


<script>
function showStep(step) {
    const totalSteps = 5;
    for (let i = 1; i <= totalSteps; i++) {
        const section = document.getElementById(`step-${i}`);
        if (i === step) {
            section.style.display = 'block';
            section.scrollIntoView({
                behavior: 'smooth'
            });
        } else {
            section.style.display = i < step ? 'block' : 'none';
        }
    }
}

document.getElementById('btnProsesSAW').addEventListener('click', function() {
    const btn = this;
    const text = document.getElementById('btnText');
    const loading = document.getElementById('btnLoading');
    const hasil = document.getElementById('hasil-saw');

    text.textContent = 'Memproses...';
    loading.classList.remove('d-none');
    btn.disabled = true;

    setTimeout(() => {
        hasil.style.display = 'block';
        btn.style.display = 'none';
        showStep(1); // tampilkan step pertama
    }, 1000);
});
</script>