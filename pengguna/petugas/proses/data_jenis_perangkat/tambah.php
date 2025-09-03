<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari formulir HTML
$nama_jenis_perangkat = $_POST['nama_jenis_perangkat'];

// Lakukan validasi data
if (empty($nama_jenis_perangkat)) {
    echo "data_tidak_lengkap";
    exit();
}

// Buat query SQL untuk menambahkan data ke dalam database
$query = "INSERT INTO data_jenis_perangkat (nama_jenis_perangkat) VALUES ('$nama_jenis_perangkat')";

// Jalankan query
if (mysqli_query($koneksi, $query)) {
    echo "success";
} else {
    echo "error";
}

// Tutup koneksi ke database
mysqli_close($koneksi);
