<?php
// Info Konek
$servername = "localhost";
$username = "root";
$password = "";
$database = "spk-saw";

// Buat koneksi
$conn = mysqli_connect($servername, $username, $password, $database);

// Periksa koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}