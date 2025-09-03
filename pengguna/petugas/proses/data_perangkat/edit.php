<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari formulir HTML
$id_data_perangkat = $_POST['id_data_perangkat'];
$nama_perangkat = $_POST['nama_perangkat'];
$id_jenis_perangkat = $_POST['id_jenis_perangkat'];
$merek = $_POST['merek'];
$kondisi = $_POST['kondisi'];
$tahun_peroleh = $_POST['tahun_peroleh'];
$tanggal_masuk = $_POST['tanggal_masuk'];

// Lakukan validasi data
if (empty($nama_perangkat) || empty($id_jenis_perangkat) || empty($merek) || empty($kondisi) || empty($tahun_peroleh) || empty($tanggal_masuk)) {
    echo "data_tidak_lengkap";
    exit();
}

// Buat query SQL untuk memperbarui data data_perangkat di database
$query = "UPDATE data_perangkat SET id_jenis_perangkat = '$id_jenis_perangkat', merek = '$merek', kondisi = '$kondisi', tahun_peroleh = '$tahun_peroleh', tanggal_masuk = '$tanggal_masuk', nama_perangkat = '$nama_perangkat' WHERE id_data_perangkat = '$id_data_perangkat'";

// Jalankan query
if (mysqli_query($koneksi, $query)) {
    echo "success";
} else {
    echo "error";
}

// Tutup koneksi ke database
mysqli_close($koneksi);
