<?php
include '../../../../keamanan/koneksi.php';

// Terima ID kib yang akan dihapus dari formulir HTML
$id_kib = $_POST['id']; // Ubah menjadi $_GET jika menggunakan metode GET

// Lakukan validasi data
if (empty($id_kib)) {
    echo "data_tidak_lengkap";
    exit();
}

// Buat query SQL untuk menghapus data kib berdasarkan ID
$query_delete_kib = "DELETE FROM kib WHERE id_kib = '$id_kib'";

// Jalankan query untuk menghapus data
if (mysqli_query($koneksi, $query_delete_kib)) {
    echo "success";
} else {
    echo "error";
}

// Tutup koneksi ke database
mysqli_close($koneksi);
