<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari formulir HTML
$nama_lengkap = $_POST['nama_lengkap'];
$username = $_POST['username'];
$password = $_POST['password'];

// Validasi data
if (empty($nama_lengkap) || empty($username) || empty($password)) {
    echo "data_tidak_lengkap";
    exit();
}


// Cek apakah username sudah ada di database
$check_query_petugas = "SELECT * FROM petugas WHERE username = '$username'";
$result_petugas = mysqli_query($koneksi, $check_query_petugas);
if (mysqli_num_rows($result_petugas) > 0) {
    echo "data_sudah_ada"; // Kirim respon "data_sudah_ada" jika email sudah terdaftar
    exit();
}

// Cek apakah username sudah ada di database
$check_query_admin = "SELECT * FROM admin WHERE username = '$username'";
$result_admin = mysqli_query($koneksi, $check_query_admin);
if (mysqli_num_rows($result_admin) > 0) {
    echo "data_sudah_ada"; // Kirim respon "data_sudah_ada" jika email sudah terdaftar
    exit();
}

// Validasi panjang dan kompleksitas password
if (strlen($password) < 8) {
    echo "error_password_length"; // Password kurang dari 8 karakter
    exit();
}

if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/", $password)) {
    echo "error_password_strength"; // Password tidak memenuhi syarat
    exit();
}

// Proses Upload Foto Profil
$upload_dir = "../../../../assets/img/fp/";
$foto_nama = $_FILES['foto_profile']['name'];
$foto_tmp = $_FILES['foto_profile']['tmp_name'];
$foto_size = $_FILES['foto_profile']['size'];
$foto_ext = pathinfo($foto_nama, PATHINFO_EXTENSION);
$foto_baru = uniqid() . "." . $foto_ext; // Membuat nama unik

// Validasi ukuran file (maksimal 2MB)
if ($foto_size > 2097152) {
    echo "error_file_size"; // File terlalu besar
    exit();
}

// Validasi tipe file (hanya JPG, PNG, JPEG)
$allowed_ext = ['jpg', 'jpeg', 'png'];
if (!in_array(strtolower($foto_ext), $allowed_ext)) {
    echo "error_file_type"; // Jenis file tidak diperbolehkan
    exit();
}

// Simpan file foto ke folder
if (!move_uploaded_file($foto_tmp, $upload_dir . $foto_baru)) {
    echo "error_upload"; // Gagal upload
    exit();
}

// Simpan data ke database
$query = "INSERT INTO petugas (nama_lengkap, username, password, fp) 
          VALUES ('$nama_lengkap', '$username', '$password', '$foto_baru')";

if (mysqli_query($koneksi, $query)) {
    echo "success";
} else {
    echo "error";
}

// Tutup koneksi
mysqli_close($koneksi);
