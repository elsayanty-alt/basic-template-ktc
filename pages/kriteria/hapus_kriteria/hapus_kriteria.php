<?php
if (isset($_POST['hapus'])) {
    $id = $_POST['id'];

    // Hapus dulu nilai-nilai yang pakai kriteria ini
    mysqli_query($conn, "DELETE FROM nilai WHERE id_kriteria = '$id'");

    // Baru hapus kriteria
    $query = mysqli_query($conn, "DELETE FROM kriteria WHERE id = '$id'");

    if ($query) {
        echo "
        <script>
        Swal.fire({
            icon: 'success',
            title: 'Dihapus!',
            text: 'Kriteria berhasil dihapus.',
            showConfirmButton: false,
            timer: 1500
        }).then(() => {
            window.location.href = '?q=kriteria';
        });
        </script>";
    } else {
        echo "
        <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Gagal menghapus kriteria.',
            showConfirmButton: false,
            timer: 2000
        }).then(() => {
            window.location.href = '?q=kriteria';
        });
        </script>";
    }
}