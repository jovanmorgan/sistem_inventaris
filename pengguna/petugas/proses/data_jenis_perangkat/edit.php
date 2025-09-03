<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari formulir HTML
$id_data_jenis_perangkat = $_POST['id_data_jenis_perangkat'];
$nama_jenis_perangkat = $_POST['nama_jenis_perangkat'];

// Lakukan validasi data
if (empty($id_data_jenis_perangkat) || empty($nama_jenis_perangkat)) {
    echo "data_tidak_lengkap";
    exit();
}

// Buat query SQL untuk memperbarui data data_jenis_perangkat di database
$query = "UPDATE data_jenis_perangkat SET nama_jenis_perangkat = '$nama_jenis_perangkat' WHERE id_data_jenis_perangkat = '$id_data_jenis_perangkat'";

// Jalankan query
if (mysqli_query($koneksi, $query)) {
    echo "success";
} else {
    echo "error";
}

// Tutup koneksi ke database
mysqli_close($koneksi);
