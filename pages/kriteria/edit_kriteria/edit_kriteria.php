<?php
if (isset($_POST['simpan_edit'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $bobot = $_POST['bobot'];
    $tipe = $_POST['tipe'];

    $query = mysqli_query($conn, "UPDATE kriteria SET 
        nama_kriteria = '$nama',
        bobot = '$bobot',
        tipe = '$tipe'
        WHERE id = '$id'
    ");

    if ($query) {
        echo "
        <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Kriteria berhasil diperbarui.',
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
            text: 'Gagal memperbarui kriteria.',
            showConfirmButton: false,
            timer: 2000
        }).then(() => {
            window.location.href = '?q=kriteria';
        });
        </script>";
    }
}