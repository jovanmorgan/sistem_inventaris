<?php
session_start();
include '../../keamanan/koneksi.php'; // pastikan file ini berisi koneksi ke DB

// Periksa apakah pengguna sudah masuk atau belum
if (!isset($_SESSION['id_petugas'])) {
    // Pengguna belum masuk, arahkan kembali ke halaman login
    header("Location: ../../berlangganan/login");
    exit;
}
