<?php
include 'conf/conf.php'; // pastikan file koneksi dipanggil

// Ambil kriteria
$kriteria = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id ASC");
$list_kriteria = [];
$bobot = [];

while ($k = mysqli_fetch_assoc($kriteria)) {
    $list_kriteria[] = $k;
    $bobot[$k['id']] = $k['bobot'];
}

// Ambil karyawan dan nilai
$karyawan = mysqli_query($conn, "SELECT * FROM karyawan ORDER BY nama ASC");
$data_nilai = [];
$max = [];
$min = [];

foreach ($list_kriteria as $k) {
    $id_k = $k['id'];
    $max[$id_k] = 0;
    $min[$id_k] = 100;
}

while ($kar = mysqli_fetch_assoc($karyawan)) {
    $id_karyawan = $kar['id'];
    $data_nilai[$id_karyawan] = [
        'nama' => $kar['nama'],
        'nip' => $kar['nip'],
        'nilai' => [],
        'normalisasi' => [],
        'total' => 0
    ];

    foreach ($list_kriteria as $k) {
        $id_kriteria = $k['id'];
        $tipe = $k['tipe'];
        $cek = mysqli_query($conn, "SELECT nilai FROM nilai WHERE id_karyawan = '$id_karyawan' AND id_kriteria = '$id_kriteria'");
        $n = mysqli_fetch_assoc($cek);
        $val = $n['nilai'] ?? 0;
        $data_nilai[$id_karyawan]['nilai'][$id_kriteria] = $val;

        if ($tipe == 'benefit') {
            if ($val > $max[$id_kriteria]) $max[$id_kriteria] = $val;
        } else {
            if ($val < $min[$id_kriteria]) $min[$id_kriteria] = $val;
        }
    }
}

// Hitung normalisasi & total
foreach ($data_nilai as $id_karyawan => &$d) {
    $total = 0;
    foreach ($list_kriteria as $k) {
        $id_kriteria = $k['id'];
        $tipe = $k['tipe'];
        $nilai_asli = $d['nilai'][$id_kriteria];

        if ($tipe == 'benefit') {
            $norm = $max[$id_kriteria] > 0 ? $nilai_asli / $max[$id_kriteria] : 0;
        } else {
            $norm = $min[$id_kriteria] > 0 ? $min[$id_kriteria] / $nilai_asli : 0;
        }

        $d['normalisasi'][$id_kriteria] = $norm;
        $total += $norm * $bobot[$id_kriteria];
    }
    $d['total'] = $total;
}
usort($data_nilai, function ($a, $b) {
    return $b['total'] <=> $a['total'];
});

// Set header Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=hasil_saw_karyawan.xls");
?>

<table border="1">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th>No</th>
            <th>Nama</th>
            <th>NIP</th>
            <?php foreach ($list_kriteria as $k): ?>
            <th><?= $k['nama_kriteria']; ?></th>
            <?php endforeach; ?>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        foreach ($data_nilai as $d):
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['nama']; ?></td>
            <td><?= $d['nip']; ?></td>
            <?php foreach ($list_kriteria as $k): ?>
            <td><?= number_format($d['normalisasi'][$k['id']] * $bobot[$k['id']], 4); ?></td>
            <?php endforeach; ?>
            <td><strong><?= number_format($d['total'], 4); ?></strong></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>