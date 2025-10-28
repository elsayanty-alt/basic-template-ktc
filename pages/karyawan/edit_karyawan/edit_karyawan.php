<?php
if (isset($_POST['simpan_edit'])) {
    $id     = $_POST['id'];
    $nama   = $_POST['nama'];
    $nip    = $_POST['nip'];
    $jabatan = $_POST['jabatan'];
    $unit   = $_POST['unit'];

    $query = mysqli_query($conn, "UPDATE karyawan SET 
        nama = '$nama',
        nip = '$nip',
        jabatan = '$jabatan',
        unit_kerja = '$unit'
        WHERE id = '$id'
    ");

    if ($query) {
        echo "
        <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data karyawan berhasil diperbarui.',
            showConfirmButton: false,
            timer: 1500
        }).then(() => {
            window.location.href = '?q=karyawan';
        });
        </script>";
    } else {
        echo "
        <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Data gagal diperbarui!',
            showConfirmButton: false,
            timer: 2000
        }).then(() => {
            window.location.href = '?q=karyawan';
        });
        </script>";
    }
}