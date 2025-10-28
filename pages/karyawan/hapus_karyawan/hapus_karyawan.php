<?php
if (isset($_POST['hapus'])) {
    $id = $_POST['id'];

    // Hapus dulu data terkait di tabel nilai
    mysqli_query($conn, "DELETE FROM nilai WHERE id_karyawan = '$id'");

    // Baru hapus karyawan
    $query = mysqli_query($conn, "DELETE FROM karyawan WHERE id = '$id'");

    if ($query) {
        echo "
        <script>
        Swal.fire({
            icon: 'success',
            title: 'Dihapus!',
            text: 'Data karyawan berhasil dihapus.',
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
            text: 'Data gagal dihapus!',
            showConfirmButton: false,
            timer: 2000
        }).then(() => {
            window.location.href = '?q=karyawan';
        });
        </script>";
    }
}