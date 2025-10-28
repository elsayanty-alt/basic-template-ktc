<?php
@$page = $_GET['q'];
if (!empty($page)) {
    switch ($page) {

        case 'beranda':
            include './pages/beranda/beranda.php';
            break;

        case 'karyawan':
            include './pages/karyawan/karyawan.php';
            break;

        case 'tambah_karyawan':
            include './pages/karyawan/tambah_karyawan/tambah_karyawan.php';
            break;

        case 'edit_karyawan':
            include './pages/karyawan/edit_karyawan/edit_karyawan.php';
            break;

        case 'hapus_karyawan':
            include './pages/karyawan/hapus_karyawan/hapus_karyawan.php';
            break;

        case 'kriteria':
            include './pages/kriteria/kriteria.php';
            break;

        case 'tambah_kriteria':
            include './pages/kriteria/tambah_kriteria/tambah_kriteria.php';
            break;

        case 'edit_kriteria':
            include './pages/kriteria/edit_kriteria/edit_kriteria.php';
            break;

        case 'hapus_kriteria':
            include './pages/kriteria/hapus_kriteria/hapus_kriteria.php';
            break;

        case 'nilai':
            include './pages/nilai/nilai.php';
            break;

        case 'simpan_nilai':
            include './pages/nilai/simpan_nilai/simpan_nilai.php';
            break;

        case 'hasil':
            include './pages/hasil/hasil.php';
            break;
    }
} else {
    include './pages/beranda/beranda.php';
}