<?php
include '../../../../keamanan/koneksi.php';

// Terima ID kir yang akan dihapus dari formulir HTML
$id_kir = $_POST['id']; // Ubah menjadi $_GET jika menggunakan metode GET

// Lakukan validasi data
if (empty($id_kir)) {
    echo "data_tidak_lengkap";
    exit();
}

// Buat query SQL untuk menghapus data kir berdasarkan ID
$query_delete_kir = "DELETE FROM kir WHERE id_kir = '$id_kir'";

// Jalankan query untuk menghapus data
if (mysqli_query($koneksi, $query_delete_kir)) {
    echo "success";
} else {
    echo "error";
}

// Tutup koneksi ke database
mysqli_close($koneksi);
