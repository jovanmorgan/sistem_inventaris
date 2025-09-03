<?php
include '../../../../keamanan/koneksi.php';

// Ambil data dari form edit
$id_kib = $_POST['id_kib'];
$kode_barang = $_POST['kode_barang'];
$nama_barang_jenis_barang = $_POST['nama_barang_jenis_barang'];
$merek_tipe = $_POST['merek_tipe'];
$ukuran_cc = $_POST['ukuran_cc'];
$bahan = $_POST['bahan'];
$tahun_pembelian = $_POST['tahun_pembelian'];
$jumlah = $_POST['jumlah'];
$pabrik = $_POST['pabrik'];
$nomor_rangka = $_POST['nomor_rangka'];
$nomor_mesin = $_POST['nomor_mesin'];
$nomor_polisi = $_POST['nomor_polisi'];
$nomor_bpkb = $_POST['nomor_bpkb'];
$kondisi = $_POST['kondisi'];
$asal_usul = $_POST['asal_usul_cara_perolehan'];
$harga = $_POST['harga'];

// Validasi
if (empty($id_kib) || empty($kode_barang) || empty($nama_barang_jenis_barang)) {
    echo "data_tidak_lengkap";
    exit();
}

// Query Update
$query = "UPDATE kib SET 
    kode_barang='$kode_barang',
    nama_barang_jenis_barang='$nama_barang_jenis_barang',
    merek_tipe='$merek_tipe',
    ukuran_cc='$ukuran_cc',
    bahan='$bahan',
    tahun_pembelian='$tahun_pembelian',
    jumlah='$jumlah',
    pabrik='$pabrik',
    nomor_rangka='$nomor_rangka',
    nomor_mesin='$nomor_mesin',
    nomor_polisi='$nomor_polisi',
    nomor_bpkb='$nomor_bpkb',
    kondisi='$kondisi',
    asal_usul_cara_perolehan='$asal_usul',
    harga='$harga'
    WHERE id_kib='$id_kib'";

// Eksekusi query
if (mysqli_query($koneksi, $query)) {
    echo "success";
} else {
    echo "error: " . mysqli_error($koneksi);
}

mysqli_close($koneksi);
