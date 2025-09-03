<?php
// Dapatkan nama halaman dari URL saat ini tanpa ekstensi .php
$current_page = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), ".php");

// Tentukan judul halaman berdasarkan nama file
switch ($current_page) {
    case 'dashboard':
        $page_title = 'Dashboard';
        $icon = 'ni ni-tv-2';
        break;
    case 'petugas':
        $page_title = 'Petugas';
        $icon = 'ni ni-user-tie';
        break;
    case 'profile':
        $page_title = 'Profile Saya';
        $icon = 'ni ni-single-02';
        break;
    case 'log_out':
        $page_title = 'Log Out';
        $icon = 'ni ni-single-copy-04';
        break;
    default:
        $page_title = 'Admin Dashboard';
        $icon = 'ni ni-tv-2';
        break;
}
