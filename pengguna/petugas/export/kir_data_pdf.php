<?php include '../fitur/nama_halaman.php'; ?>

<!-- logika kepala_Kantor -->

<?php

include '../../../keamanan/koneksi.php';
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

            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Kode Barang</th>
                            <th class="text-center">Nama Barang</th>
                            <th class="text-center">Merek / Model</th>
                            <th class="text-center">Nomor Register</th>
                            <th class="text-center">Nomor Seri Publik</th>
                            <th class="text-center">Ukuran</th>
                            <th class="text-center">Bahan</th>
                            <th class="text-center">Tahun</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-center">Harga</th>
                            <th class="text-center">Baik</th>
                            <th class="text-center">Rusak Berat</th>
                            <th class="text-center">Keterangan / Mutasi</th>
                        </tr>
                    </thead>
                    <tbody id="load_data">
                        <?php

                        $search = isset($_GET['search']) ? $_GET['search'] : '';
                        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                        $limit = 10;
                        $offset = ($page - 1) * $limit;

                        // Query data dari tabel kir
                        $query = "
                            SELECT *
                            FROM kir
                            WHERE nama_barang LIKE ?
                            LIMIT ?, ?
                        ";
                        $stmt = $koneksi->prepare($query);
                        $search_param = '%' . $search . '%';
                        $stmt->bind_param("sii", $search_param, $offset, $limit);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        // Hitung total halaman
                        $total_query = "
                            SELECT COUNT(*) as total 
                            FROM kir 
                            WHERE nama_barang LIKE ?
                        ";
                        $stmt_total = $koneksi->prepare($total_query);
                        $stmt_total->bind_param("s", $search_param);
                        $stmt_total->execute();
                        $total_result = $stmt_total->get_result();
                        $total_row = $total_result->fetch_assoc();
                        $total_pages = ceil($total_row['total'] / $limit);
                        $nomor = $offset + 1;
                        while ($row = $result->fetch_assoc()) :
                        ?>
                        <tr>
                            <td class="align-middle text-center"><?= $nomor++; ?></td>
                            <td class="align-middle text-center">
                                <?= htmlspecialchars($row['nomor_kode_barang']); ?>
                            </td>
                            <td class="align-middle text-center">
                                <?= htmlspecialchars($row['nama_barang']); ?>
                            </td>
                            <td class="align-middle text-center">
                                <?= htmlspecialchars($row['merek_model']); ?>
                            </td>
                            <td class="align-middle text-center">
                                <?= htmlspecialchars($row['nomor_register']); ?>
                            </td>
                            <td class="align-middle text-center">
                                <?= htmlspecialchars($row['nomor_seri_publik']); ?>
                            </td>
                            <td class="align-middle text-center">
                                <?= htmlspecialchars($row['ukuran']); ?>
                            </td>
                            <td class="align-middle text-center">
                                <?= htmlspecialchars($row['bahan']); ?>
                            </td>
                            <td class="align-middle text-center">
                                <?= htmlspecialchars($row['tahun_pembelian']); ?>
                            </td>
                            <td class="align-middle text-center">
                                <?= htmlspecialchars($row['jumlah_barang']); ?>
                            </td>
                            <td class="align-middle text-center">
                                <?= number_format($row['harga_beli_perolehan'], 0, ',', '.'); ?>
                            </td>
                            <td class="align-middle text-center">
                                <?= htmlspecialchars($row['keadaan_barang_baik']); ?>
                            </td>
                            <td class="align-middle text-center">
                                <?= htmlspecialchars($row['keadaan_barang_rusak_berat']); ?>
                            </td>
                            <td class="align-middle text-center">
                                <?= htmlspecialchars($row['keterangan_mutasi']); ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Bagian tanda tangan -->
        <div class="row mt-5">

            <!-- Kolom Petugas -->
            <div class="col-6 text-center">
                <p id="date"></p>
                <p><strong class="gelar">Petugas</strong></p>
                <!-- Jika ada tanda tangan petugas -->
                <!-- <img src="../../../assets/img/tanda_tangan/petugas.png" alt="Tanda Tangan Petugas"
                    style="width:120px; height:auto; margin:30px 0;"> -->
                <p class="signature-name">_______________________</p>
            </div>
            <!-- Kolom Pemimpin -->
            <div class="col-6 text-center">
                <p id="date2"></p>
                <p><strong class="gelar">Pemimpin</strong></p>
                <!-- Jika ada tanda tangan pemimpin -->
                <!-- <img src="../../../assets/img/tanda_tangan/pemimpin.png" alt="Tanda Tangan Pemimpin"
                    style="width:120px; height:auto; margin:30px 0;"> -->
                <p class="signature-name">_______________________</p>
            </div>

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