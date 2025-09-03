<?php
include '../../../../keamanan/koneksi.php';

// Terima data dari formulir HTML
$id_petugas = $_POST['id_petugas'];
$nama_lengkap = $_POST['nama_lengkap'];
$username = $_POST['username'];
$password = $_POST['password'];

// Validasi data tidak boleh kosong
if (empty($id_petugas) || empty($nama_lengkap) || empty($username) || empty($password)) {
    echo "data_tidak_lengkap";
    exit();
}

// Cek apakah username sudah ada (selain milik sendiri)
$check_query = "SELECT * FROM admin WHERE username = '$username'";
$result = mysqli_query($koneksi, $check_query);
if (mysqli_num_rows($result) > 0) {
    echo "data_sudah_ada"; // Username sudah digunakan oleh orang lain
    exit();
}


// Cek apakah username sudah ada di database
$check_query_petugas = "SELECT * FROM petugas WHERE username = '$username' AND id_petugas != '$id_petugas'";
$result_petugas = mysqli_query($koneksi, $check_query_petugas);
if (mysqli_num_rows($result_petugas) > 0) {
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

// Cek apakah ada file foto yang diunggah
if (!empty($_FILES['foto_profile']['name'])) {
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

    // Ambil foto lama
    $query_old_fp = "SELECT fp FROM petugas WHERE id_petugas = '$id_petugas'";
    $result_old_fp = mysqli_query($koneksi, $query_old_fp);
    $row_old_fp = mysqli_fetch_assoc($result_old_fp);
    $foto_lama = $row_old_fp['fp'];

    // Hapus foto lama jika ada
    if (!empty($foto_lama) && file_exists($upload_dir . $foto_lama)) {
        unlink($upload_dir . $foto_lama);
    }

    // Simpan file foto baru ke folder
    if (!move_uploaded_file($foto_tmp, $upload_dir . $foto_baru)) {
        echo "error_upload"; // Gagal upload
        exit();
    }

    // Update data termasuk foto baru
    $query = "UPDATE petugas SET 
              nama_lengkap = '$nama_lengkap', 
              username = '$username', 
              password = '$password', 
              fp = '$foto_baru' 
              WHERE id_petugas = '$id_petugas'";
} else {
    // Update data tanpa mengubah foto
    $query = "UPDATE petugas SET 
              nama_lengkap = '$nama_lengkap', 
              username = '$username', 
              password = '$password' 
              WHERE id_petugas = '$id_petugas'";
}

// Eksekusi query
if (mysqli_query($koneksi, $query)) {
    echo "success";
} else {
    echo "error";
}

// Tutup koneksi
mysqli_close($koneksi);
