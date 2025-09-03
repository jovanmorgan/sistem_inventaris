<?php
include '../../../../keamanan/koneksi.php';

// Terima ID data_ruangan yang akan dihapus dari formulir HTML
$id_data_ruangan = $_POST['id']; // Ubah menjadi $_GET jika menggunakan metode GET

// Lakukan validasi data
if (empty($id_data_ruangan)) {
    echo "data_tidak_lengkap";
    exit();
}

// Buat query SQL untuk menghapus data data_ruangan berdasarkan ID
$query_delete_data_ruangan = "DELETE FROM data_ruangan WHERE id_data_ruangan = '$id_data_ruangan'";

// Jalankan query untuk menghapus data
if (mysqli_query($koneksi, $query_delete_data_ruangan)) {
    echo "success";
} else {
    echo "error";
}

// Tutup koneksi ke database
mysqli_close($koneksi);
