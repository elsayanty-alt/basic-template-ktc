<?php
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $bobot = $_POST['bobot'];
    $tipe = $_POST['tipe'];

    $query = mysqli_query($conn, "INSERT INTO kriteria (nama_kriteria, bobot, tipe) 
                                  VALUES ('$nama', '$bobot', '$tipe')");

    if ($query) {
        echo "
        <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Kriteria berhasil ditambahkan.',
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
            text: 'Gagal menambahkan kriteria.',
            showConfirmButton: false,
            timer: 2000
        }).then(() => {
            window.location.href = '?q=kriteria';
        });
        </script>";
    }
}