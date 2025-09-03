<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari formulir HTML
$no_ruangan = $_POST['no_ruangan'];
$nama_ruangan = $_POST['nama_ruangan'];

// Lakukan validasi data
if (empty($no_ruangan)) {
    echo "data_tidak_lengkap";
    exit();
}

// Buat query SQL untuk menambahkan data ke dalam database
$query = "INSERT INTO data_ruangan (no_ruangan, nama_ruangan) VALUES ('$no_ruangan', '$nama_ruangan')";

// Jalankan query
if (mysqli_query($koneksi, $query)) {
    echo "success";
} else {
    echo "error";
}

// Tutup koneksi ke database
mysqli_close($koneksi);
