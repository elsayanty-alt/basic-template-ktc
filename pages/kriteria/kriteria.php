<?php
$status = $_GET['status'] ?? '';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="card-body">
                    <div class="d-sm-flex d-block align-items-center justify-content-between mb-4">
                        <h5 class="card-title fw-semibold">Kriteria Penilaian</h5>
                    </div>

                    <!-- Form Tambah Kriteria -->
                    <form method="POST" action="?q=tambah_kriteria">
                        <div class="row g-3">
                            <div class="col-md-5">
                                <input type="text" class="form-control" name="nama" placeholder="Nama Kriteria"
                                    required>
                            </div>
                            <div class="col-md-2">
                                <input type="number" step="0.0001" class="form-control" name="bobot" placeholder="Bobot"
                                    required>
                            </div>
                            <div class="col-md-3">
                                <select name="tipe" class="form-control" required>
                                    <option disabled selected>Tipe</option>
                                    <option value="benefit">Benefit</option>
                                    <option value="cost">Cost</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
                            </div>
                        </div>
                    </form>

                    <!-- Table Data -->
                    <div class="table-responsive mt-4">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kriteria</th>
                                    <th>Bobot</th>
                                    <th>Tipe</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $data = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id DESC");
                                while ($d = mysqli_fetch_assoc($data)) :
                                ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $d['nama_kriteria']; ?></td>
                                    <td><?= $d['bobot']; ?></td>
                                    <td><?= ucfirst($d['tipe']); ?></td>
                                    <td>
                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#modalEdit<?= $d['id']; ?>">Edit</button>
                                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#modalHapus<?= $d['id']; ?>">Delete</button>
                                    </td>
                                </tr>

                                <!-- Modal Edit -->
                                <div class="modal fade" id="modalEdit<?= $d['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <form method="POST" action="?q=edit_kriteria">
                                            <input type="hidden" name="id" value="<?= $d['id']; ?>">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Kriteria</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-2">
                                                        <label>Nama Kriteria</label>
                                                        <input type="text" name="nama" class="form-control"
                                                            value="<?= $d['nama_kriteria']; ?>" required>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label>Bobot</label>
                                                        <input type="number" name="bobot" step="0.0001"
                                                            class="form-control" value="<?= $d['bobot']; ?>" required>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label>Tipe</label>
                                                        <select name="tipe" class="form-control" required>
                                                            <option value="benefit"
                                                                <?= $d['tipe'] == 'benefit' ? 'selected' : ''; ?>>
                                                                Benefit</option>
                                                            <option value="cost"
                                                                <?= $d['tipe'] == 'cost' ? 'selected' : ''; ?>>Cost
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" name="simpan_edit"
                                                        class="btn btn-primary">Simpan Perubahan</button>
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Batal</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <!-- Modal Hapus -->
                                <div class="modal fade" id="modalHapus<?= $d['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <form method="POST" action="?q=hapus_kriteria">
                                            <input type="hidden" name="id" value="<?= $d['id']; ?>">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Hapus Kriteria</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    Yakin ingin menghapus <strong><?= $d['nama_kriteria']; ?></strong>?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" name="hapus" class="btn btn-danger">Ya,
                                                        Hapus</button>
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Batal</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>