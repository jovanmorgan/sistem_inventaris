<?php
ini_set('display_errors', 0);
ob_start();

require '../../../vendor/autoload.php';
include '../../../keamanan/koneksi.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

// === Buat Spreadsheet ===
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// =========================
// JUDUL & INFORMASI HEADER
// =========================
$sheet->setCellValue('A1', 'KARTU INVENTARIS BARANG (KIB)');
$sheet->mergeCells('A1:R1');
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
$sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$sheet->setCellValue('A2', 'B. PERALATAN DAN MESIN');
$sheet->mergeCells('A2:R2');
$sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
$sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// Info lokasi
$sheet->setCellValue('A3', 'KODE LOKASI : 16.14.1.02.06.01.');
$sheet->mergeCells('A3:R3');
$sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

$sheet->setCellValue('R3', 'LAMPIRAN 2.2');
$sheet->getStyle('R3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

// =========================
// HEADER TABEL
// =========================
$headers = [
    'No.',
    'Kode Barang',
    'Nama Barang/Jenis Barang',
    'Nomor Register',
    'Merk/Tipe',
    'Ukuran/CC',
    'Bahan',
    'Tahun Pembelian',
    'Jumlah',
    'Pabrik',
    'Rangka',
    'Mesin',
    'Polisi',
    'BPKB',
    'Kondisi (B, KB, RB)',
    'Asal Usul Cara Perolehan',
    'Harga (Rp)',
    'Keterangan'
];

// tulis header di baris 5
$col = 'A';
foreach ($headers as $header) {
    $sheet->setCellValue($col . '5', $header);
    $sheet->getStyle($col . '5')->getFont()->setBold(true);
    $sheet->getStyle($col . '5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
    $col++;
}

// =========================
// AMBIL DATA DARI DB (tabel kib)
// =========================
$result = $koneksi->query("SELECT * FROM kib ORDER BY id_kib ASC");

$rowNum = 6;
$no = 1;
while ($row = $result->fetch_assoc()) {
    $sheet->setCellValue('A' . $rowNum, $no);
    $sheet->setCellValue('B' . $rowNum, $row['kode_barang']);
    $sheet->setCellValue('C' . $rowNum, $row['nama_barang_jenis_barang']);
    $sheet->setCellValue('D' . $rowNum, $row['nomor_register']);
    $sheet->setCellValue('E' . $rowNum, $row['merek_tipe']);
    $sheet->setCellValue('F' . $rowNum, $row['ukuran_cc']);
    $sheet->setCellValue('G' . $rowNum, $row['bahan']);
    $sheet->setCellValue('H' . $rowNum, $row['tahun_pembelian']);
    $sheet->setCellValue('I' . $rowNum, $row['jumlah']);
    $sheet->setCellValue('J' . $rowNum, $row['pabrik']);
    $sheet->setCellValue('K' . $rowNum, $row['nomor_rangka']);
    $sheet->setCellValue('L' . $rowNum, $row['nomor_mesin']);
    $sheet->setCellValue('M' . $rowNum, $row['nomor_polisi']);
    $sheet->setCellValue('N' . $rowNum, $row['nomor_bpkb']);
    $sheet->setCellValue('O' . $rowNum, $row['kondisi']);
    $sheet->setCellValue('P' . $rowNum, $row['asal_usul_cara_perolehan']);
    $sheet->setCellValue('Q' . $rowNum, $row['harga']);
    $sheet->setCellValue('R' . $rowNum, $row['keterangan']);
    $rowNum++;
    $no++;
}

// =========================
// STYLING
// =========================
$lastRow = $rowNum - 1;

// border tabel
$sheet->getStyle("A5:R{$lastRow}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

// rata tengah untuk nomor & angka
$sheet->getStyle("A6:A{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$sheet->getStyle("F6:I{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$sheet->getStyle("H6:H{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// format harga jadi rupiah
$sheet->getStyle("Q6:Q{$lastRow}")->getNumberFormat()->setFormatCode('#,##0');

// auto size kolom
foreach (range('A', 'R') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// =========================
// FOOTER TANDA TANGAN
// =========================
$sheet->setCellValue('N' . ($lastRow + 3), 'Kupang, ' . date('d F Y'));
$sheet->mergeCells("N" . ($lastRow + 3) . ":R" . ($lastRow + 3));
$sheet->getStyle("N" . ($lastRow + 3))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$sheet->setCellValue('N' . ($lastRow + 4), 'Pengurus Barang');
$sheet->mergeCells("N" . ($lastRow + 4) . ":R" . ($lastRow + 4));
$sheet->getStyle("N" . ($lastRow + 4))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// =========================
// OUTPUT
// =========================
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="KIB_B_Peralatan_dan_Mesin.xlsx"');
header('Cache-Control: max-age=0');

if (ob_get_length()) ob_end_clean();

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
