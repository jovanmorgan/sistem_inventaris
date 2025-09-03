<?php
include '../../../../keamanan/koneksi.php';

// Terima ID data_jenis_perangkat yang akan dihapus dari formulir HTML
$id_data_jenis_perangkat = $_POST['id']; // Ubah menjadi $_GET jika menggunakan metode GET

// Lakukan validasi data
if (empty($id_data_jenis_perangkat)) {
    echo "data_tidak_lengkap";
    exit();
}

// Buat query SQL untuk menghapus data data_jenis_perangkat berdasarkan ID
$query_delete_data_jenis_perangkat = "DELETE FROM data_jenis_perangkat WHERE id_data_jenis_perangkat = '$id_data_jenis_perangkat'";

// Jalankan query untuk menghapus data
if (mysqli_query($koneksi, $query_delete_data_jenis_perangkat)) {
    echo "success";
} else {
    echo "error";
}

// Tutup koneksi ke database
mysqli_close($koneksi);
