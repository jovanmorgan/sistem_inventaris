<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari formulir HTML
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

// Buat query SQL untuk menambahkan data ke dalam database
$query = "INSERT INTO data_perangkat (nama_perangkat, id_jenis_perangkat, merek, kondisi, tahun_peroleh, tanggal_masuk) VALUES ('$nama_perangkat','$id_jenis_perangkat','$merek','$kondisi','$tahun_peroleh','$tanggal_masuk')";

// Jalankan query
if (mysqli_query($koneksi, $query)) {
    echo "success";
} else {
    echo "error";
}

// Tutup koneksi ke database
mysqli_close($koneksi);
