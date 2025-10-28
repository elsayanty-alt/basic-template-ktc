<?php
// Ambil data seperti sebelumnya
$total_karyawan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM karyawan"))['total'];
$total_kriteria = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM kriteria"))['total'];
$total_nilai = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT id_karyawan) as total FROM nilai"))['total'];
$teratas = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT k.nama, SUM(n.nilai * kr.bobot) AS total
    FROM nilai n
    JOIN karyawan k ON n.id_karyawan = k.id
    JOIN kriteria kr ON n.id_kriteria = kr.id
    GROUP BY n.id_karyawan
    ORDER BY total DESC
    LIMIT 1
"));
?>


<div class="container-fluid">
    <!--  Row 1 -->
    <div class="row">
        <div class="col-lg-8 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="card-body">
                    <div class="d-sm-flex d-block align-items-center justify-content-between mb-4">
                        <div class="mb-3 mb-sm-0">
                            <h5 class="card-title fw-semibold">Statistik SPK</h5>
                        </div>
                        <div>
                            <select class="form-select" disabled>
                                <option value="1">Data Saat Ini</option>
                            </select>
                        </div>
                    </div>
                    <div id="chartspk"></div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="row g-3">

                <!-- Total Karyawan -->
                <div class="col-lg-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <h6 class="card-title fw-semibold">Total Karyawan</h6>
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h4 class="fw-bold"><?= $total_karyawan; ?></h4>
                                    <p class="text-muted mb-0">Yang terdaftar</p>
                                </div>
                                <div class="bg-primary text-white rounded-circle p-3">
                                    <i class="ti ti-users fs-5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Kriteria -->
                <div class="col-lg-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <h6 class="card-title fw-semibold">Total Kriteria</h6>
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h4 class="fw-bold"><?= $total_kriteria; ?></h4>
                                    <p class="text-muted mb-0">Digunakan dalam penilaian</p>
                                </div>
                                <div class="bg-info text-white rounded-circle p-3">
                                    <i class="ti ti-list-check fs-5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sudah Dinilai -->
                <div class="col-lg-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <h6 class="card-title fw-semibold">Sudah Dinilai</h6>
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h4 class="fw-bold"><?= $total_nilai; ?> Karyawan</h4>
                                    <p class="text-muted mb-0">Memiliki data nilai</p>
                                </div>
                                <div class="bg-success text-white rounded-circle p-3">
                                    <i class="ti ti-check fs-5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Peringkat Tertinggi -->
                <div class="col-lg-12">
                    <div class="card shadow-sm border-0 bg-light-success">
                        <div class="card-body p-4">
                            <h6 class="card-title fw-semibold">Peringkat Tertinggi</h6>
                            <?php if ($teratas): ?>
                            <h5 class="fw-bold text-success"><?= $teratas['nama']; ?></h5>
                            <p class="text-muted mb-0">Skor: <?= number_format($teratas['total'], 4); ?></p>
                            <?php else: ?>
                            <p class="text-muted mb-0">Belum ada data nilai</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    var options = {
        chart: {
            type: 'bar',
            height: 350
        },
        series: [{
            name: 'Total',
            data: [
                <?= $total_karyawan ?>,
                <?= $total_kriteria ?>,
                <?= $total_nilai ?>,
                <?= $teratas ? number_format($teratas['total'], 2, '.', '') : 0 ?>
            ]
        }],
        xaxis: {
            categories: ['Karyawan', 'Kriteria', 'Sudah Dinilai', 'Skor Tertinggi'],
            labels: {
                style: {
                    fontSize: '14px'
                }
            }
        },
        colors: ['#ed9432'],
        plotOptions: {
            bar: {
                borderRadius: 5,
                columnWidth: '45%'
            }
        },
        dataLabels: {
            enabled: true
        },
        tooltip: {
            y: {
                formatter: function(val) {
                    return val;
                }
            }
        }
    };

    var chart = new ApexCharts(document.querySelector("#chartspk"), options);
    chart.render();
});
</script>