<?php

if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $nip = $_POST['nip'];
    $jabatan = $_POST['jabatan'];
    $unit = $_POST['unit'];

    $query = mysqli_query($conn, "INSERT INTO karyawan (nama, nip, jabatan, unit_kerja) 
                                  VALUES ('$nama', '$nip', '$jabatan', '$unit')");

    if ($query) {
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data karyawan berhasil ditambahkan.',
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
            text: 'Data gagal ditambahkan!',
            showConfirmButton: false,
            timer: 2000
        }).then(() => {
            window.location.href = '?q=karyawan';
        });
        </script>";
    }
}