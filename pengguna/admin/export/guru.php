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

        <p>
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
                            <th class="text-center">Nomor</th>
                            <th class="text-center">Nama Lengkap</th>
                            <th class="text-center">NIP</th>
                            <th class="text-center">Username</th>
                            <th class="text-center">Password</th>
                            <th class="text-center">Mata Pelajaran</th>
                            <th class="text-center">Foto Profil</th>
                        </tr>
                    </thead>
                    <tbody id="load_data">

                        <?php

                        // Mengambil data dari tabel Staf
                        $search = $_GET['search'] ?? '';
                        $page = (int)($_GET['page'] ?? 1);
                        $limit = 10;
                        $offset = ($page - 1) * $limit;

                        // Query utama
                        $query = "
    SELECT g.id_Staf, g.nama_lengkap, g.nip, g.username, g.password, g.fp
    FROM Staf g
    WHERE g.nama_lengkap LIKE ? OR g.nip LIKE ? OR g.username LIKE ?
    LIMIT ?, ?
";
                        $stmt = $koneksi->prepare($query);
                        $search_param = '%' . $search . '%';
                        $stmt->bind_param("sssii", $search_param, $search_param, $search_param, $offset, $limit);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        // Hitung total halaman
                        $total_query = "
    SELECT COUNT(*) as total 
    FROM Staf g
    WHERE g.nama_lengkap LIKE ? OR g.nip LIKE ? OR g.username LIKE ?
";
                        $stmt_total = $koneksi->prepare($total_query);
                        $stmt_total->bind_param("sss", $search_param, $search_param, $search_param);
                        $stmt_total->execute();
                        $total_result = $stmt_total->get_result();
                        $total_row = $total_result->fetch_assoc();
                        $total_pages = ceil($total_row['total'] / $limit);

                        $nomor = $offset + 1;
                        while ($row = $result->fetch_assoc()):
                            // Ambil semua mapel Staf ini dari tabel relasi
                            $stmt_mapel = $koneksi->prepare("
                            SELECT m.nama_mapel FROM mapel m 
                            INNER JOIN Staf_mapel gm ON m.id_mapel = gm.id_mapel 
                            WHERE gm.id_Staf = ?
                        ");
                            $stmt_mapel->bind_param("i", $row['id_Staf']);
                            $stmt_mapel->execute();
                            $result_mapel = $stmt_mapel->get_result();

                            $nama_mapel_list = [];
                            while ($mapel = $result_mapel->fetch_assoc()) {
                                $nama_mapel_list[] = $mapel['nama_mapel'];
                            }
                            $mapel_display = implode(", ", $nama_mapel_list);

                            // Untuk keperluan edit: ambil ID mapel
                            $mapel_id = [];
                            $q = mysqli_query($koneksi, "SELECT id_mapel FROM Staf_mapel WHERE id_Staf = '{$row['id_Staf']}'");
                            while ($r = mysqli_fetch_assoc($q)) {
                                $mapel_id[] = $r['id_mapel'];
                            }

                        ?>

                            <tr>
                                <td class="text-center"><?= $nomor++; ?></td>
                                <td class="text-center"><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                                <td class="text-center"><?= htmlspecialchars($row['nip']); ?></td>
                                <td class="text-center"><?= htmlspecialchars($row['username']); ?></td>
                                <td class="text-center">
                                    <span class="password-mask" id="passmask-<?= $row['id_Staf']; ?>">
                                        <?= str_repeat('•', strlen($row['password'])); ?>
                                    </span>
                                    <span class="real-password d-none" id="passtext-<?= $row['id_Staf']; ?>">
                                        <?= htmlspecialchars($row['password']); ?>
                                    </span>
                                    <button class="btn btn-link text-xs p-0"
                                        onclick="togglePassword('<?= $row['id_Staf']; ?>')">👁️</button>
                                </td>
                                <td class="text-center"><?= htmlspecialchars($mapel_display); ?></td>
                                <td class="text-center">
                                    <?php if (!empty($row['fp'])): ?>
                                        <a href="../../../assets/img/fp/<?= $row['fp']; ?>" target="_blank">
                                            <img src="../../../assets/img/fp/<?= htmlspecialchars($row['fp']); ?>"
                                                alt="Foto Profil" width="50" height="50" class="rounded-circle">
                                        </a>
                                    <?php else: ?>
                                        <span class="text-secondary text-xs">Tidak ada foto</span>
                                    <?php endif; ?>
                                </td>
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