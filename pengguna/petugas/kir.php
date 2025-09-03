<?php include 'fitur/penggunah.php'; ?>

<!DOCTYPE html>
<html lang="en">

<?php include 'fitur/head.php'; ?>

<?php include 'fitur/nama_halaman.php'; ?>

<body class="g-sidenav-show   bg-gray-100">
    <div class="min-height-300 bg-gradient-success position-absolute w-100"></div>

    <!-- sidebar -->
    <?php include 'fitur/sidebar.php'; ?>

    <main class="main-content position-relative border-radius-lg ">

        <!-- Navbar -->
        <?php include 'fitur/navbar.php'; ?>
        <!-- End Navbar -->

        <div class="container-fluid py-4">
            <div class="row">

                <div class="col-12">
                    <div class="card mb-4">
                        <!-- Konten Utama -->
                        <div class="card-body px-3 pt-3 pb-2">
                            <!-- Header dengan kata sambutan -->
                            <div class="card-header pb-0 text-center">
                                <h4>Selamat Datang!</h4>
                                <p class="text-sm">Berikut adalah tabel <?= htmlspecialchars($page_title) ?> data yang
                                    dapat Anda kelola. Gunakan fitur
                                    pencarian untuk menemukan data dengan cepat, atau tambahkan data baru menggunakan
                                    tombol di bawah.
                                </p>
                            </div>

                            <form method="GET" action="">
                                <div class="input-group">
                                    <!-- Input pencarian -->
                                    <input type="text" class="form-control"
                                        placeholder="Cari Data <?= htmlspecialchars($page_title) ?>..." name="search"
                                        value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
                                        style="height: 50px;">
                                    <!-- Tombol pencarian -->
                                    <button class="btn btn-outline-secondary" type="submit"
                                        style="height: 50px;">Cari</button>
                                </div>
                            </form>

                            <?php include "fitur/tombol.php" ?>
                        </div>
                    </div>
                </div>

                <div class="col-12" id="load_data">
                    <?php
                    include '../../keamanan/koneksi.php';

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
                    ?>

                    <div class="card mb-4">
                        <div class="card-body px-0 pt-0 pb-2">
                            <div class="table-responsive p-0">
                                <?php if ($result->num_rows > 0): ?>
                                <table class="table align-items-center mb-0">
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
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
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
                                            <td class="align-middle text-center">
                                                <!-- Tombol Edit -->
                                                <button class="btn btn-primary btn-sm mt-3" onclick="openEditModal(
                                            '<?= $row['id_kir']; ?>',
                                            '<?= $row['nama_barang']; ?>',
                                            '<?= $row['merek_model']; ?>',
                                            '<?= $row['nomor_register']; ?>',
                                            '<?= $row['nomor_seri_publik']; ?>',
                                            '<?= $row['ukuran']; ?>',
                                            '<?= $row['bahan']; ?>',
                                            '<?= $row['tahun_pembelian']; ?>',
                                            '<?= $row['nomor_kode_barang']; ?>',
                                            '<?= $row['jumlah_barang']; ?>',
                                            '<?= $row['harga_beli_perolehan']; ?>',
                                            '<?= $row['keadaan_barang_baik']; ?>',
                                            '<?= $row['keadaan_barang_rusak_berat']; ?>',
                                            '<?= $row['keterangan_mutasi']; ?>'
                                        )">Edit</button>
                                                <button class="btn btn-danger btn-sm mt-3"
                                                    onclick="hapus('<?= $row['id_kir']; ?>')">Hapus</button>

                                                <form action="export/kir_pdf" method="GET"
                                                    style="display: inline-block;">
                                                    <input type="hidden" name="id"
                                                        value="<?php echo $row['id_kir']; ?>">
                                                    <button type="submit" class="btn btn-primary btn-sm m-1">
                                                        <i class="fas fa-print"></i> Cetak Label Inventaris
                                                    </button>
                                                </form>

                                                <form action="export/kir_data_pdf" method="GET"
                                                    style="display: inline-block;">
                                                    <input type="hidden" name="id"
                                                        value="<?php echo $row['id_kir']; ?>">
                                                    <button type="submit" class="btn btn-warning btn-sm m-1"><i
                                                            class="fas fa-print"></i> Cetak Data
                                                        PDF</button>
                                                </form>

                                                <form action="export/kir_excel" method="GET"
                                                    style="display: inline-block;">
                                                    <input type="hidden" name="id_kir"
                                                        value="<?php echo $row['id_kir']; ?>">
                                                    <button type="submit" class="btn btn-success btn-sm m-1">
                                                        <i class="fas fa-file-excel"></i> Cetak Data Excel
                                                    </button>
                                                </form>

                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                                <?php else: ?>
                                <p class="text-center mt-4">Data tidak ditemukan 🗂️.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="card mb-4">
                        <!-- Konten Utama -->
                        <div class="card-body px-3 pt-3 pb-2">
                            <!-- Pagination -->
                            <div>
                                <nav>
                                    <ul class="pagination justify-content-center ">
                                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                        <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                                            <a class="page-link text-white"
                                                href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>"><?php echo $i; ?></a>
                                        </li>
                                        <?php endfor; ?>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- footer -->
                <?php include_once 'fitur/footer.php'; ?>
            </div>
    </main>

    <!-- awal pop Up -->

    <div class="modal-pop-up" style="z-index: 100">

        <!-- Modal Tambah -->
        <div class="modal fade" id="tambahDataModal" tabindex="-1" aria-labelledby="tambahDataModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="tambahDataModalLabel">Tambah Data KIR</h5>
                        <button type="button" class="btn-close text-dark" id="closeTambahModal" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="tambahForm" method="POST" action="proses/kir/tambah.php">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nama_barang" class="form-label">Nama Barang</label>
                                    <input type="text" id="nama_barang" name="nama_barang" class="form-control"
                                        required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="merek_model" class="form-label">Merek / Model</label>
                                    <input type="text" id="merek_model" name="merek_model" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="nomor_register" class="form-label">Nomor Register</label>
                                    <input type="text" id="nomor_register" name="nomor_register" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="nomor_seri_publik" class="form-label">Nomor Seri Publik</label>
                                    <input type="text" id="nomor_seri_publik" name="nomor_seri_publik"
                                        class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="ukuran" class="form-label">Ukuran</label>
                                    <input type="text" id="ukuran" name="ukuran" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="bahan" class="form-label">Bahan</label>
                                    <input type="text" id="bahan" name="bahan" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="tahun_pembelian" class="form-label">Tahun Pembelian</label>
                                    <input type="number" id="tahun_pembelian" name="tahun_pembelian"
                                        class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="nomor_kode_barang" class="form-label">Nomor Kode Barang</label>
                                    <input type="text" id="nomor_kode_barang" name="nomor_kode_barang"
                                        class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="jumlah_barang" class="form-label">Jumlah Barang</label>
                                    <input type="number" id="jumlah_barang" name="jumlah_barang" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="harga_beli_perolehan" class="form-label">Harga Beli / Perolehan</label>
                                    <input type="number" id="harga_beli_perolehan" name="harga_beli_perolehan"
                                        class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="keadaan_barang_baik" class="form-label">Keadaan Barang Baik</label>
                                    <input type="number" id="keadaan_barang_baik" name="keadaan_barang_baik"
                                        class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="keadaan_barang_rusak_berat" class="form-label">Keadaan Barang Rusak
                                        Berat</label>
                                    <input type="number" id="keadaan_barang_rusak_berat"
                                        name="keadaan_barang_rusak_berat" class="form-control">
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="keterangan_mutasi" class="form-label">Keterangan Mutasi</label>
                                    <textarea id="keterangan_mutasi" name="keterangan_mutasi"
                                        class="form-control"></textarea>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Edit -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editDataModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Data KIR</h5>
                        <button type="button" class="btn-close text-dark" id="closeEditModal" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="editForm" method="POST" action="proses/kir/edit.php">
                            <input type="hidden" id="edit_id" name="id_kir">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="edit_nama_barang" class="form-label">Nama Barang</label>
                                    <input type="text" id="edit_nama_barang" name="nama_barang" class="form-control"
                                        required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_merek_model" class="form-label">Merek / Model</label>
                                    <input type="text" id="edit_merek_model" name="merek_model" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_nomor_register" class="form-label">Nomor Register</label>
                                    <input type="text" id="edit_nomor_register" name="nomor_register"
                                        class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_nomor_seri_publik" class="form-label">Nomor Seri Publik</label>
                                    <input type="text" id="edit_nomor_seri_publik" name="nomor_seri_publik"
                                        class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_ukuran" class="form-label">Ukuran</label>
                                    <input type="text" id="edit_ukuran" name="ukuran" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_bahan" class="form-label">Bahan</label>
                                    <input type="text" id="edit_bahan" name="bahan" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_tahun_pembelian" class="form-label">Tahun Pembelian</label>
                                    <input type="number" id="edit_tahun_pembelian" name="tahun_pembelian"
                                        class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_nomor_kode_barang" class="form-label">Nomor Kode Barang</label>
                                    <input type="text" id="edit_nomor_kode_barang" name="nomor_kode_barang"
                                        class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_jumlah_barang" class="form-label">Jumlah Barang</label>
                                    <input type="number" id="edit_jumlah_barang" name="jumlah_barang"
                                        class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_harga_beli_perolehan" class="form-label">Harga Beli /
                                        Perolehan</label>
                                    <input type="number" id="edit_harga_beli_perolehan" name="harga_beli_perolehan"
                                        class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_keadaan_barang_baik" class="form-label">Keadaan Barang Baik</label>
                                    <input type="number" id="edit_keadaan_barang_baik" name="keadaan_barang_baik"
                                        class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_keadaan_barang_rusak_berat" class="form-label">Keadaan Barang Rusak
                                        Berat</label>
                                    <input type="number" id="edit_keadaan_barang_rusak_berat"
                                        name="keadaan_barang_rusak_berat" class="form-control">
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="edit_keterangan_mutasi" class="form-label">Keterangan Mutasi</label>
                                    <textarea id="edit_keterangan_mutasi" name="keterangan_mutasi"
                                        class="form-control"></textarea>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script>
        function openEditModal(id, nama_barang, merek_model, nomor_register, nomor_seri_publik, ukuran, bahan,
            tahun_pembelian, nomor_kode_barang, jumlah_barang, harga_beli_perolehan,
            keadaan_barang_baik, keadaan_barang_rusak_berat, keterangan_mutasi) {
            let editModal = new bootstrap.Modal(document.getElementById('editModal'));

            document.getElementById('edit_id').value = id;
            document.getElementById('edit_nama_barang').value = nama_barang;
            document.getElementById('edit_merek_model').value = merek_model;
            document.getElementById('edit_nomor_register').value = nomor_register;
            document.getElementById('edit_nomor_seri_publik').value = nomor_seri_publik;
            document.getElementById('edit_ukuran').value = ukuran;
            document.getElementById('edit_bahan').value = bahan;
            document.getElementById('edit_tahun_pembelian').value = tahun_pembelian;
            document.getElementById('edit_nomor_kode_barang').value = nomor_kode_barang;
            document.getElementById('edit_jumlah_barang').value = jumlah_barang;
            document.getElementById('edit_harga_beli_perolehan').value = harga_beli_perolehan;
            document.getElementById('edit_keadaan_barang_baik').value = keadaan_barang_baik;
            document.getElementById('edit_keadaan_barang_rusak_berat').value = keadaan_barang_rusak_berat;
            document.getElementById('edit_keterangan_mutasi').value = keterangan_mutasi;

            editModal.show();
        }
        </script>




    </div>

    <!-- akhir pop up -->


    <?php include_once 'fitur/js.php'; ?>
</body>

</html>

</html>