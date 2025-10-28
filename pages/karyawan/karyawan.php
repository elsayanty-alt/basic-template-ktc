<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="card-body">
                    <div class="d-sm-flex d-block align-items-center justify-content-between mb-4">
                        <h5 class="card-title fw-semibold">Karyawan</h5>
                    </div>

                    <!-- Form Tambah Karyawan -->
                    <form method="POST" action="?q=tambah_karyawan">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <input type="text" class="form-control" name="nama" placeholder="Nama" required>
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control" name="nip" placeholder="NIP" required>
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control" name="jabatan" placeholder="Jabatan">
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control" name="unit" placeholder="Unit Kerja">
                            </div>
                            <div class="col-md-12 mt-2">
                                <button type="submit" name="tambah" class="btn btn-primary">Tambah Karyawan</button>
                            </div>
                        </div>
                    </form>
                    <!-- Table Data -->
                    <div class="table-responsive mt-4">
                        <table class="table table-bordered table-striped table-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>NIP</th>
                                    <th>Jabatan</th>
                                    <th>Unit Kerja</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $data = mysqli_query($conn, "SELECT * FROM karyawan ORDER BY id DESC");
                                while ($d = mysqli_fetch_assoc($data)) :
                                ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $d['nama']; ?></td>
                                    <td><?= $d['nip']; ?></td>
                                    <td><?= $d['jabatan']; ?></td>
                                    <td><?= $d['unit_kerja']; ?></td>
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
                                        <form method="POST" action="?q=edit_karyawan">
                                            <input type="hidden" name="id" value="<?= $d['id']; ?>">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Karyawan</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-2">
                                                        <label>Nama</label>
                                                        <input type="text" name="nama" class="form-control"
                                                            value="<?= $d['nama']; ?>" required>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label>NIP</label>
                                                        <input type="text" name="nip" class="form-control"
                                                            value="<?= $d['nip']; ?>" required>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label>Jabatan</label>
                                                        <input type="text" name="jabatan" class="form-control"
                                                            value="<?= $d['jabatan']; ?>">
                                                    </div>
                                                    <div class="mb-2">
                                                        <label>Unit Kerja</label>
                                                        <input type="text" name="unit" class="form-control"
                                                            value="<?= $d['unit_kerja']; ?>">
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
                                        <form method="POST" action="?q=hapus_karyawan">
                                            <input type="hidden" name="id" value="<?= $d['id']; ?>">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Hapus Karyawan</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    Yakin ingin menghapus karyawan <strong><?= $d['nama']; ?></strong>?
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