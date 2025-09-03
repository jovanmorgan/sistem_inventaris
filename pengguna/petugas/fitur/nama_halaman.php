<?php
// Dapatkan nama halaman dari URL saat ini tanpa ekstensi .php
$current_page = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), ".php");

// Tentukan judul halaman berdasarkan nama file
switch ($current_page) {
    case 'dashboard':
        $page_title = 'Dashboard';
        $icon = 'ni ni-tv-2';
        break;
    case 'data_jenis_perangkat':
        $page_title = 'Jenis Perangkat';
        $icon = 'ni ni-laptop';
        break;
    case 'data_perangkat':
        $page_title = 'Data Perangkat';
        $icon = 'ni ni-laptop';
        break;
    case 'data_ruangan':
        $page_title = 'Data Ruangan';
        $icon = 'ni ni-building';
        break;
    case 'kib':
        $page_title = 'KIB';
        $icon = 'ni ni-archive';
        break;
    case 'kib_data_pdf':
        $page_title = 'KIB';
        $icon = 'ni ni-archive';
        break;
    case 'kir':
        $page_title = 'KIR';
        $icon = 'ni ni-box';
        break;
    case 'kir_data_pdf':
        $page_title = 'KIR';
        $icon = 'ni ni-box';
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
