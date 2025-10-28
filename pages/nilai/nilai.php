<?php
// Ambil data karyawan
$karyawan = mysqli_query($conn, "SELECT * FROM karyawan ORDER BY nama ASC");

// Ambil semua kriteria
$kriteria = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id ASC");
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="card-body">
                    <div class="d-sm-flex d-block align-items-center justify-content-between mb-4">
                        <h5 class="card-title fw-semibold">Input Nilai Karyawan</h5>
                    </div>

                    <form method="POST" action="?q=simpan_nilai">
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="karyawan">Pilih Karyawan</label>
                                <select name="id_karyawan" class="form-control" required>
                                    <option value="" disabled selected>-- Pilih Karyawan --</option>
                                    <?php while ($kar = mysqli_fetch_assoc($karyawan)) : ?>
                                    <option value="<?= $kar['id']; ?>"><?= $kar['nama']; ?> - <?= $kar['nip']; ?>
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <?php while ($k = mysqli_fetch_assoc($kriteria)) : ?>
                            <div class="col-md-4 mb-3">
                                <label><?= $k['nama_kriteria']; ?></label>
                                <input type="number" step="0.001" class="form-control" name="nilai[<?= $k['id']; ?>]"
                                    min="0" max="100" required>

                            </div>
                            <?php endwhile; ?>
                        </div>

                        <button type="submit" name="simpan" class="btn btn-primary mt-2">Simpan Nilai</button>
                    </form>
                    <hr class="my-4">
                    <h5 class="card-title fw-semibold mb-3">Daftar Nilai Karyawan</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>NIP</th>
                                    <?php
                                    // Ambil semua kriteria lagi untuk header
                                    $kr = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id ASC");
                                    $list_kriteria = [];
                                    while ($k = mysqli_fetch_assoc($kr)) {
                                        $list_kriteria[] = $k;
                                        echo "<th>{$k['nama_kriteria']}</th>";
                                    }
                                    ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $kar = mysqli_query($conn, "SELECT * FROM karyawan ORDER BY nama ASC");
                                while ($row = mysqli_fetch_assoc($kar)) :
                                ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $row['nama']; ?></td>
                                    <td><?= $row['nip']; ?></td>
                                    <?php foreach ($list_kriteria as $k) :
                                            // Cek nilai per karyawan dan per kriteria
                                            $id_karyawan = $row['id'];
                                            $id_kriteria = $k['id'];
                                            $cek = mysqli_query($conn, "SELECT nilai FROM nilai WHERE id_karyawan = '$id_karyawan' AND id_kriteria = '$id_kriteria'");
                                            $nilai = mysqli_fetch_assoc($cek);
                                        ?>
                                    <td><?= $nilai['nilai'] ?? '-'; ?></td>
                                    <?php endforeach; ?>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>