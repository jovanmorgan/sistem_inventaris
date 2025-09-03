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

                    // Query dengan JOIN ke data_perangkat dan data_jenis_perangkat
                    $query = "
        SELECT *
        FROM kib
        WHERE nama_barang_jenis_barang LIKE ?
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
        FROM kib 
        WHERE nama_barang_jenis_barang LIKE ?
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
                                            <th class="text-center">Merek/Tipe</th>
                                            <th class="text-center">Ukuran/CC</th>
                                            <th class="text-center">Bahan</th>
                                            <th class="text-center">Tahun</th>
                                            <th class="text-center">Jumlah</th>
                                            <th class="text-center">Pabrik</th>
                                            <th class="text-center">No. Rangka</th>
                                            <th class="text-center">No. Mesin</th>
                                            <th class="text-center">No. Polisi</th>
                                            <th class="text-center">No. BPKB</th>
                                            <th class="text-center">Kondisi</th>
                                            <th class="text-center">Asal Usul</th>
                                            <th class="text-center">Harga</th>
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
                                                <?= htmlspecialchars($row['kode_barang']); ?></td>
                                            <td class="align-middle text-center">
                                                <?= htmlspecialchars($row['nama_barang_jenis_barang']); ?></td>
                                            <td class="align-middle text-center">
                                                <?= htmlspecialchars($row['merek_tipe']); ?></td>
                                            <td class="align-middle text-center">
                                                <?= htmlspecialchars($row['ukuran_cc']); ?></td>
                                            <td class="align-middle text-center"><?= htmlspecialchars($row['bahan']); ?>
                                            </td>
                                            <td class="align-middle text-center">
                                                <?= htmlspecialchars($row['tahun_pembelian']); ?></td>
                                            <td class="align-middle text-center">
                                                <?= htmlspecialchars($row['jumlah']); ?></td>
                                            <td class="align-middle text-center">
                                                <?= htmlspecialchars($row['pabrik']); ?></td>
                                            <td class="align-middle text-center">
                                                <?= htmlspecialchars($row['nomor_rangka']); ?></td>
                                            <td class="align-middle text-center">
                                                <?= htmlspecialchars($row['nomor_mesin']); ?></td>
                                            <td class="align-middle text-center">
                                                <?= htmlspecialchars($row['nomor_polisi']); ?></td>
                                            <td class="align-middle text-center">
                                                <?= htmlspecialchars($row['nomor_bpkb']); ?></td>
                                            <td class="align-middle text-center">
                                                <?= htmlspecialchars($row['kondisi']); ?></td>
                                            <td class="align-middle text-center">
                                                <?= htmlspecialchars($row['asal_usul_cara_perolehan']); ?></td>
                                            <td class="align-middle text-center">
                                                <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                                            <td class="align-middle text-center">
                                                <!-- Tombol Edit -->
                                                <button class="btn btn-primary btn-sm mt-3" onclick="openEditModal(
                                            '<?= $row['id_kib']; ?>',
                                            '<?= $row['kode_barang']; ?>',
                                            '<?= $row['nama_barang_jenis_barang']; ?>',
                                            '<?= $row['merek_tipe']; ?>',
                                            '<?= $row['ukuran_cc']; ?>',
                                            '<?= $row['bahan']; ?>',
                                            '<?= $row['tahun_pembelian']; ?>',
                                            '<?= $row['jumlah']; ?>',
                                            '<?= $row['pabrik']; ?>',
                                            '<?= $row['nomor_rangka']; ?>',
                                            '<?= $row['nomor_mesin']; ?>',
                                            '<?= $row['nomor_polisi']; ?>',
                                            '<?= $row['nomor_bpkb']; ?>',
                                            '<?= $row['kondisi']; ?>',
                                            '<?= $row['asal_usul_cara_perolehan']; ?>',
                                            '<?= $row['harga']; ?>'
                                        )">Edit</button>
                                                <button class="btn btn-danger btn-sm mt-3"
                                                    onclick="hapus('<?= $row['id_kib']; ?>')">Hapus</button>

                                                <form action="export/kib_data_pdf" method="GET"
                                                    style="display: inline-block;">
                                                    <input type="hidden" name="id"
                                                        value="<?php echo $row['id_kib']; ?>">
                                                    <button type="submit" class="btn btn-warning btn-sm m-1"><i
                                                            class="fas fa-print"></i> Cetak Data
                                                        PDF</button>
                                                </form>

                                                <form action="export/kib_excel" method="GET"
                                                    style="display: inline-block;">
                                                    <input type="hidden" name="id_kib"
                                                        value="<?php echo $row['id_kib']; ?>">
                                                    <button type="submit" class="btn btn-success btn-sm m-1"><i
                                                            class="fas fa-file-excel"></i> Cetak Data
                                                        Excel</button>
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
                <!-- modal-lg biar lebih lega -->
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="tambahDataModalLabel">Tambah Jenis Perangkat</h5>
                        <button type="button" class="btn-close text-dark" id="closeTambahModal" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="tambahForm" method="POST" action="proses/data_ruangan/tambah.php">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="kode_barang" class="form-label">Kode Barang</label>
                                    <input type="text" id="kode_barang" name="kode_barang" class="form-control"
                                        required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="nama_barang_jenis_barang" class="form-label">Nama Barang / Jenis
                                        Barnag</label>
                                    <input type="text" id="nama_barang_jenis_barang" name="nama_barang_jenis_barang"
                                        class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="merek_tipe" class="form-label">Merek / Tipe</label>
                                    <input type="text" id="merek_tipe" name="merek_tipe" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="ukuran_cc" class="form-label">Ukuran / CC</label>
                                    <input type="text" id="ukuran_cc" name="ukuran_cc" class="form-control">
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
                                    <label for="jumlah" class="form-label">Jumlah</label>
                                    <input type="number" id="jumlah" name="jumlah" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="pabrik" class="form-label">Pabrik</label>
                                    <input type="text" id="pabrik" name="pabrik" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="nomor_rangka" class="form-label">Nomor Rangka</label>
                                    <input type="text" id="nomor_rangka" name="nomor_rangka" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="nomor_mesin" class="form-label">Nomor Mesin</label>
                                    <input type="text" id="nomor_mesin" name="nomor_mesin" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="nomor_polisi" class="form-label">Nomor Polisi</label>
                                    <input type="text" id="nomor_polisi" name="nomor_polisi" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="nomor_bpkb" class="form-label">Nomor BPKB</label>
                                    <input type="text" id="nomor_bpkb" name="nomor_bpkb" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="kondisi" class="form-label">Kondisi</label>
                                    <input type="text" id="kondisi" name="kondisi" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="asal_usul" class="form-label">Asal Usul / Cara Perolehan</label>
                                    <input type="text" id="asal_usul" name="asal_usul_cara_perolehan"
                                        class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="harga" class="form-label">Harga</label>
                                    <input type="number" id="harga" name="harga" class="form-control">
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
                <!-- modal-lg biar lebih lega -->
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Data KIB</h5>
                        <button type="button" class="btn-close text-dark" id="closeEditModal" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="editForm" method="POST" action="proses/kib/edit.php">
                            <input type="hidden" id="edit_id" name="id_kib">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="edit_kode_barang" class="form-label">Kode Barang</label>
                                    <input type="text" id="edit_kode_barang" name="kode_barang" class="form-control"
                                        required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_nama_barang_jenis_barang" class="form-label">Nama Barang / Jenis
                                        Barang</label>
                                    <input type="text" id="edit_nama_barang_jenis_barang"
                                        name="nama_barang_jenis_barang" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_merek_tipe" class="form-label">Merek / Tipe</label>
                                    <input type="text" id="edit_merek_tipe" name="merek_tipe" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_ukuran_cc" class="form-label">Ukuran / CC</label>
                                    <input type="text" id="edit_ukuran_cc" name="ukuran_cc" class="form-control">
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
                                    <label for="edit_jumlah" class="form-label">Jumlah</label>
                                    <input type="number" id="edit_jumlah" name="jumlah" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_pabrik" class="form-label">Pabrik</label>
                                    <input type="text" id="edit_pabrik" name="pabrik" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_nomor_rangka" class="form-label">Nomor Rangka</label>
                                    <input type="text" id="edit_nomor_rangka" name="nomor_rangka" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_nomor_mesin" class="form-label">Nomor Mesin</label>
                                    <input type="text" id="edit_nomor_mesin" name="nomor_mesin" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_nomor_polisi" class="form-label">Nomor Polisi</label>
                                    <input type="text" id="edit_nomor_polisi" name="nomor_polisi" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_nomor_bpkb" class="form-label">Nomor BPKB</label>
                                    <input type="text" id="edit_nomor_bpkb" name="nomor_bpkb" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_kondisi" class="form-label">Kondisi</label>
                                    <input type="text" id="edit_kondisi" name="kondisi" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_asal_usul" class="form-label">Asal Usul / Cara Perolehan</label>
                                    <input type="text" id="edit_asal_usul" name="asal_usul_cara_perolehan"
                                        class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_harga" class="form-label">Harga</label>
                                    <input type="number" id="edit_harga" name="harga" class="form-control">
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
        function openEditModal(id, kode_barang, nama_barang_jenis_barang, merek_tipe, ukuran_cc, bahan,
            tahun_pembelian, jumlah, pabrik, nomor_rangka, nomor_mesin, nomor_polisi, nomor_bpkb, kondisi, asal_usul,
            harga) {
            let editModal = new bootstrap.Modal(document.getElementById('editModal'));

            document.getElementById('edit_id').value = id;
            document.getElementById('edit_kode_barang').value = kode_barang;
            document.getElementById('edit_nama_barang_jenis_barang').value = nama_barang_jenis_barang;
            document.getElementById('edit_merek_tipe').value = merek_tipe;
            document.getElementById('edit_ukuran_cc').value = ukuran_cc;
            document.getElementById('edit_bahan').value = bahan;
            document.getElementById('edit_tahun_pembelian').value = tahun_pembelian;
            document.getElementById('edit_jumlah').value = jumlah;
            document.getElementById('edit_pabrik').value = pabrik;
            document.getElementById('edit_nomor_rangka').value = nomor_rangka;
            document.getElementById('edit_nomor_mesin').value = nomor_mesin;
            document.getElementById('edit_nomor_polisi').value = nomor_polisi;
            document.getElementById('edit_nomor_bpkb').value = nomor_bpkb;
            document.getElementById('edit_kondisi').value = kondisi;
            document.getElementById('edit_asal_usul').value = asal_usul;
            document.getElementById('edit_harga').value = harga;

            editModal.show();
        }
        </script>




    </div>

    <!-- akhir pop up -->


    <?php include_once 'fitur/js.php'; ?>
</body>

</html>

</html>