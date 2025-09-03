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
$sheet->setCellValue('A1', 'KARTU INVENTARIS RUANGAN');
$sheet->mergeCells('A1:M1');
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
$sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// Info instansi
$sheet->setCellValue('A2', 'SKPD');
$sheet->setCellValue('B2', ': DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL');
$sheet->setCellValue('A3', 'KOTA');
$sheet->setCellValue('B3', ': KUPANG');
$sheet->setCellValue('A4', 'RUANGAN');
$sheet->setCellValue('B4', ': KEPALA DINAS');

$sheet->setCellValue('I2', 'NO. KODE LOKASI : 16 14 10');
$sheet->mergeCells('I2:M2');
$sheet->getStyle('I2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

$sheet->setCellValue('I3', 'LAMPIRAN 31');
$sheet->mergeCells('I3:M3');
$sheet->getStyle('I3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

// =========================
// HEADER TABEL
// =========================
$headers = [
    'No',
    'Nama Barang / Jenis Barang',
    'Merek/Model',
    'No. Seri Pabrik',
    'Ukuran',
    'Bahan',
    'Tahun Pembuatan/pembelian',
    'No. Kode Barang',
    'Jumlah Barang/Register (x)',
    'Harga Beli/Perolehan',
    'Keadaan Barang Baik (B)',
    'Keadaan Barang Kurang Baik (KB)',
    'Keadaan Barang Rusak Berat (RB)',
    'Keterangan Mutasi dll'
];

// Tulis header mulai baris 6
$col = 'A';
foreach ($headers as $header) {
    $sheet->setCellValue($col . '6', $header);
    $sheet->getStyle($col . '6')->getFont()->setBold(true);
    $sheet->getStyle($col . '6')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setWrapText(true);
    $col++;
}

// =========================
// AMBIL DATA DARI DB
// =========================
$result = $koneksi->query("SELECT * FROM kir ORDER BY id_kir ASC");

$rowNum = 7;
$no = 1;
while ($row = $result->fetch_assoc()) {
    $sheet->setCellValue('A' . $rowNum, $no);
    $sheet->setCellValue('B' . $rowNum, $row['nama_barang']);
    $sheet->setCellValue('C' . $rowNum, $row['merek_model']);
    $sheet->setCellValue('D' . $rowNum, $row['nomor_seri_publik']);
    $sheet->setCellValue('E' . $rowNum, $row['ukuran']);
    $sheet->setCellValue('F' . $rowNum, $row['bahan']);
    $sheet->setCellValue('G' . $rowNum, $row['tahun_pembelian']);
    $sheet->setCellValue('H' . $rowNum, $row['nomor_kode_barang']);
    $sheet->setCellValue('I' . $rowNum, $row['jumlah_barang']);
    $sheet->setCellValue('J' . $rowNum, $row['harga_beli_perolehan']);
    $sheet->setCellValue('K' . $rowNum, $row['keadaan_barang_baik']);
    $sheet->setCellValue('L' . $rowNum, $row['keadaan_barang_kurang_baik']);
    $sheet->setCellValue('M' . $rowNum, $row['keadaan_barang_rusak_berat']);
    $sheet->setCellValue('N' . $rowNum, $row['keterangan_mutasi']);
    $rowNum++;
    $no++;
}

// =========================
// STYLING
// =========================
$lastRow = $rowNum - 1;

// border tabel
$sheet->getStyle("A6:N{$lastRow}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

// rata tengah untuk angka & nomor
$sheet->getStyle("A7:A{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$sheet->getStyle("G7:I{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// atur lebar kolom
foreach (range('A', 'N') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// =========================
// FOOTER TANDA TANGAN
// =========================
$sheet->setCellValue('I' . ($lastRow + 3), 'Kupang, ' . date('d F Y'));
$sheet->mergeCells("I" . ($lastRow + 3) . ":N" . ($lastRow + 3));
$sheet->getStyle("I" . ($lastRow + 3))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$sheet->setCellValue('I' . ($lastRow + 4), 'Pengurus Barang');
$sheet->mergeCells("I" . ($lastRow + 4) . ":N" . ($lastRow + 4));
$sheet->getStyle("I" . ($lastRow + 4))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$sheet->setCellValue('A' . ($lastRow + 5), 'A.n. Kepala Dinas Kependudukan dan Pencatatan Sipil Kota Kupang');
$sheet->mergeCells("A" . ($lastRow + 5) . ":E" . ($lastRow + 5));

$sheet->setCellValue('A' . ($lastRow + 6), 'Sekretaris');
$sheet->mergeCells("A" . ($lastRow + 6) . ":E" . ($lastRow + 6));

// =========================
// OUTPUT
// =========================
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="Kartu_Inventaris_Ruangan.xlsx"');
header('Cache-Control: max-age=0');

if (ob_get_length()) ob_end_clean();

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
