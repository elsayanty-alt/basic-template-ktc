<?php
if (isset($_POST['simpan'])) {
    $id_karyawan = $_POST['id_karyawan'];
    $nilai = $_POST['nilai']; // nilai[id_kriteria] => angka

    // Hapus nilai lama untuk karyawan ini
    mysqli_query($conn, "DELETE FROM nilai WHERE id_karyawan = '$id_karyawan'");

    $sukses = true;
    foreach ($nilai as $id_kriteria => $val) {
        $insert = mysqli_query($conn, "INSERT INTO nilai (id_karyawan, id_kriteria, nilai) 
                                       VALUES ('$id_karyawan', '$id_kriteria', '$val')");
        if (!$insert) $sukses = false;
    }

    if ($sukses) {
        echo "
        <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Nilai berhasil disimpan.',
            showConfirmButton: false,
            timer: 1500
        }).then(() => {
            window.location.href = '?q=nilai';
        });
        </script>";
    } else {
        echo "
        <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Gagal menyimpan nilai.',
            showConfirmButton: false,
            timer: 2000
        }).then(() => {
            window.location.href = '?q=nilai';
        });
        </script>";
    }
}