<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari formulir HTML
$id_data_ruangan = $_POST['id_data_ruangan'];
$no_ruangan = $_POST['no_ruangan'];
$nama_ruangan = $_POST['nama_ruangan'];

// Lakukan validasi data
if (empty($id_data_ruangan) || empty($no_ruangan) || empty($nama_ruangan)) {
    echo "data_tidak_lengkap";
    exit();
}

// Buat query SQL untuk memperbarui data data_ruangan di database
$query = "UPDATE data_ruangan SET no_ruangan = '$no_ruangan', nama_ruangan = '$nama_ruangan' WHERE id_data_ruangan = '$id_data_ruangan'";

// Jalankan query
if (mysqli_query($koneksi, $query)) {
    echo "success";
} else {
    echo "error";
}

// Tutup koneksi ke database
mysqli_close($koneksi);
