<?php include '../fitur/nama_halaman.php'; ?>

<!-- logika kepala_Kantor -->

<?php

include '../../../keamanan/koneksi.php';

// Mengambil id_kepala_Kantor dari data paling pertama di tabel kepala_Kantor
$query_kepala_Kantor = mysqli_query($koneksi, "SELECT * FROM kepala_Kantor ORDER BY id_kepala_Kantor ASC LIMIT 1");
$data_kepala_Kantor = mysqli_fetch_assoc($query_kepala_Kantor);

// Menetapkan ID dan Nama kepala_Kantor
$id_kepala_Kantor = $data_kepala_Kantor['id_kepala_Kantor'] ?? null;
$nama_kepala_Kantor = $data_kepala_Kantor['nama_lengkap'] ?? 'kepala_Kantor Telkom Kefa';

?>
<!DOCTYPE html>
<html lang="en">

<?php include '../fitur/head_export.php'; ?>

<body>
    <div class="container mt-4" id="pdfContent">
        <?php include '../fitur/kop_surat.php'; ?>
        <div class="">
            <h3 class="text-center">Data <?php echo $page_title; ?></h3>
            <?php
            // Menghubungkan ke database
            include '../../../keamanan/koneksi.php';
            ?>

            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th class="text-center text-secondary text-xxs font-weight-bolder opacity-7">
                                No</th>
                            <th class="text-center text-secondary text-xxs font-weight-bolder opacity-7">
                                NIS</th>
                            <th class="text-center text-secondary text-xxs font-weight-bolder opacity-7">
                                Nama Siswa</th>
                            <th class="text-center text-secondary text-xxs font-weight-bolder opacity-7">
                                Nama Staf</th>
                            <th class="text-center text-secondary text-xxs font-weight-bolder opacity-7">
                                NIP</th>
                            <th class="text-center text-secondary text-xxs font-weight-bolder opacity-7">
                                Kelas</th>
                            <th class="text-center text-secondary text-xxs font-weight-bolder opacity-7">
                                Waktu</th>
                            <th class="text-center text-secondary text-xxs font-weight-bolder opacity-7">
                                Tahun Ajaran</th>
                            <th class="text-center text-secondary text-xxs font-weight-bolder opacity-7">
                                Keterangan</th>
                        </tr>
                    </thead>
                    <tbody id="load_data">
                        <?php
                        include '../../../keamanan/koneksi.php';

                        $search = isset($_GET['search']) ? $_GET['search'] : '';
                        $id_kelas = isset($_GET['id_kelas']) ? intval($_GET['id_kelas']) : 0;
                        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                        $limit = 10;
                        $offset = ($page - 1) * $limit;

                        // Query ambil data absensi berdasarkan kelas dan nama siswa
                        $query = "
    SELECT 
        a.id_absensi,
        s.nis AS nis_siswa,
        s.nama_lengkap AS nama_siswa,
        g.nip AS nip_Staf,
        g.nama_lengkap AS nama_Staf,
        k.nama_kelas,
        a.waktu,
        a.tahun_ajaran,
        a.keterangan
    FROM absensi a
    LEFT JOIN siswa s ON a.id_siswa = s.id_siswa
    LEFT JOIN Staf g ON a.id_Staf = g.id_Staf
    LEFT JOIN kelas k ON a.id_kelas = k.id_kelas
    WHERE s.nama_lengkap LIKE ? AND a.id_kelas = ?
    ORDER BY a.waktu DESC
    LIMIT ?, ?
";

                        $stmt = $koneksi->prepare($query);
                        $search_param = '%' . $search . '%';
                        $stmt->bind_param("siii", $search_param, $id_kelas, $offset, $limit);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        // Hitung total halaman
                        $total_query = "
    SELECT COUNT(*) as total
    FROM absensi a
    LEFT JOIN siswa s ON a.id_siswa = s.id_siswa
    WHERE s.nama_lengkap LIKE ? AND a.id_kelas = ?
";
                        $stmt_total = $koneksi->prepare($total_query);
                        $stmt_total->bind_param("si", $search_param, $id_kelas);
                        $stmt_total->execute();
                        $total_result = $stmt_total->get_result();
                        $total_row = $total_result->fetch_assoc();
                        $total_pages = ceil($total_row['total'] / $limit);

                        $nomor = $offset + 1;
                        while ($row = $result->fetch_assoc()) :
                        ?>
                            <tr>
                                <td class="text-center"><span class="text-xs"><?php echo $nomor++; ?></span></td>
                                <td class="text-center"><span
                                        class="text-xs"><?php echo htmlspecialchars($row['nis_siswa']); ?></span></td>
                                <td class="text-center"><span
                                        class="text-xs"><?php echo htmlspecialchars($row['nama_siswa']); ?></span></td>
                                <td class="text-center"><span
                                        class="text-xs"><?php echo htmlspecialchars($row['nama_Staf']); ?></span></td>
                                <td class="text-center"><span
                                        class="text-xs"><?php echo htmlspecialchars($row['nip_Staf']); ?></span></td>
                                <td class="text-center"><span
                                        class="text-xs"><?php echo htmlspecialchars($row['nama_kelas']); ?></span></td>
                                <td class="text-center"><span
                                        class="text-xs"><?php echo htmlspecialchars($row['waktu']); ?></span></td>
                                <td class="text-center"><span
                                        class="text-xs"><?php echo htmlspecialchars($row['tahun_ajaran']); ?></span></td>
                                <td class="text-center"><span
                                        class="text-xs"><?php echo htmlspecialchars($row['keterangan']); ?></span></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>

                </table>
            </div>
        </div>

        <div class="signature" id="signature">
            <p id="date"></p>
            <p><strong class="gelar">KEPALA Kantor SDN Inpres Nunbaun</strong></p>
            <p class="signature-name"><?php echo $nama_kepala_Kantor; ?></p>
        </div>
    </div>


    <div class="text-center mt-3">
        <button id="downloadPDF" class="btn btn-primary">Download PDF</button>
    </div>

    <!-- Link html2pdf.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
    <?php include '../fitur/js_export.php'; ?>

</body>

</html>