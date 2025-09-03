<?php
include '../../../../keamanan/koneksi.php';

// Ambil data dari form
$id_kir                   = $_POST['id_kir'];
$nama_barang              = $_POST['nama_barang'];
$merek_model              = $_POST['merek_model'];
$nomor_register           = $_POST['nomor_register'];
$nomor_seri_publik        = $_POST['nomor_seri_publik'];
$ukuran                   = $_POST['ukuran'];
$bahan                    = $_POST['bahan'];
$tahun_pembelian          = $_POST['tahun_pembelian'];
$nomor_kode_barang        = $_POST['nomor_kode_barang'];
$jumlah_barang            = $_POST['jumlah_barang'];
$harga_beli_perolehan     = $_POST['harga_beli_perolehan'];
$keadaan_barang_baik      = $_POST['keadaan_barang_baik'];
$keadaan_barang_rusak_berat = $_POST['keadaan_barang_rusak_berat'];
$keterangan_mutasi        = $_POST['keterangan_mutasi'];

// Validasi data minimal
if (empty($id_kir) || empty($nama_barang)) {
    echo "data_tidak_lengkap";
    exit();
}

// Query Update
$query = "UPDATE kir SET 
    nama_barang='$nama_barang',
    merek_model='$merek_model',
    nomor_register='$nomor_register',
    nomor_seri_publik='$nomor_seri_publik',
    ukuran='$ukuran',
    bahan='$bahan',
    tahun_pembelian='$tahun_pembelian',
    nomor_kode_barang='$nomor_kode_barang',
    jumlah_barang='$jumlah_barang',
    harga_beli_perolehan='$harga_beli_perolehan',
    keadaan_barang_baik='$keadaan_barang_baik',
    keadaan_barang_rusak_berat='$keadaan_barang_rusak_berat',
    keterangan_mutasi='$keterangan_mutasi'
    WHERE id_kir='$id_kir'";

// Eksekusi query
if (mysqli_query($koneksi, $query)) {
    echo "success";
} else {
    echo "error: " . mysqli_error($koneksi);
}

mysqli_close($koneksi);
