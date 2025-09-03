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

                    // Query dengan JOIN ke data_jenis_perangkat untuk ambil nama_jenis_perangkat
                    $query = "
        SELECT 
            dp.id_data_perangkat, 
            dp.nama_perangkat, 
            djp.nama_jenis_perangkat,
            djp.id_data_jenis_perangkat,
            dp.merek, 
            dp.kondisi, 
            dp.tahun_peroleh, 
            dp.tanggal_masuk
        FROM 
            data_perangkat dp
        JOIN 
            data_jenis_perangkat djp 
            ON dp.id_jenis_perangkat = djp.id_data_jenis_perangkat
        WHERE 
            dp.nama_perangkat LIKE ?
        LIMIT ?, ?
    ";
                    $stmt = $koneksi->prepare($query);
                    $search_param = '%' . $search . '%';
                    $stmt->bind_param("sii", $search_param, $offset, $limit);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    // Hitung total data
                    $total_query = "
        SELECT COUNT(*) as total 
        FROM data_perangkat dp
        JOIN data_jenis_perangkat djp ON dp.id_jenis_perangkat = djp.id_data_jenis_perangkat
        WHERE dp.nama_perangkat LIKE ?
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
                                                <th
                                                    class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    No</th>
                                                <th
                                                    class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    ID Perangkat</th>
                                                <th
                                                    class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Nama Perangkat</th>
                                                <th
                                                    class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Jenis Perangkat</th>
                                                <th
                                                    class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Merek</th>
                                                <th
                                                    class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Kondisi</th>
                                                <th
                                                    class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Tahun Peroleh</th>
                                                <th
                                                    class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Tanggal Masuk</th>
                                                <th
                                                    class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                    Aksi</th>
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
                                                        <?= htmlspecialchars($row['id_data_perangkat']); ?></td>
                                                    <td class="align-middle text-center">
                                                        <?= htmlspecialchars($row['nama_perangkat']); ?></td>
                                                    <td class="align-middle text-center">
                                                        <?= htmlspecialchars($row['nama_jenis_perangkat']); ?></td>
                                                    <td class="align-middle text-center"><?= htmlspecialchars($row['merek']); ?>
                                                    </td>
                                                    <td class="align-middle text-center">
                                                        <?= htmlspecialchars($row['kondisi']); ?></td>
                                                    <td class="align-middle text-center">
                                                        <?= htmlspecialchars($row['tahun_peroleh']); ?></td>
                                                    <td class="align-middle text-center">
                                                        <?= htmlspecialchars($row['tanggal_masuk']); ?></td>
                                                    <td class="align-middle text-center">
                                                        <button class="btn btn-primary btn-sm mt-3" onclick="openEditModal(
                                            '<?= $row['id_data_perangkat']; ?>',
                                            '<?= addslashes($row['nama_perangkat']); ?>',
                                            '<?= addslashes($row['id_data_jenis_perangkat']); ?>',
                                            '<?= addslashes($row['merek']); ?>',
                                            '<?= addslashes($row['kondisi']); ?>',
                                            '<?= $row['tahun_peroleh']; ?>',
                                            '<?= $row['tanggal_masuk']; ?>'
                                        )">Edit</button>
                                                        <button class="btn btn-danger btn-sm mt-3"
                                                            onclick="hapus('<?= $row['id_data_perangkat']; ?>')">Hapus</button>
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
        <!-- Modal Tambah Data Perangkat -->
        <div class="modal fade" id="tambahDataModal" tabindex="-1" aria-labelledby="tambahDataModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="tambahDataModalLabel">Tambah Data Perangkat</h5>
                        <button type="button" class="btn-close text-dark" id="closeTambahModal" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="tambahForm" method="POST" action="proses/data_perangkat/tambah.php">

                            <!-- Nama Perangkat -->
                            <div class="mb-3">
                                <label for="tambah_nama_perangkat" class="form-label">Nama Perangkat</label>
                                <input type="text" id="tambah_nama_perangkat" name="nama_perangkat" class="form-control"
                                    placeholder="Masukkan nama perangkat" required>
                            </div>

                            <!-- Jenis Perangkat (Dropdown) -->
                            <div class="mb-3">
                                <label for="tambah_id_jenis_perangkat" class="form-label">Jenis Perangkat</label>
                                <select id="tambah_id_jenis_perangkat" name="id_jenis_perangkat" class="form-select"
                                    required>
                                    <option value="" disabled selected>Pilih Jenis Perangkat</option>
                                    <?php
                                    // Ambil data jenis perangkat dari database
                                    $jenis_query = "SELECT id_data_jenis_perangkat, nama_jenis_perangkat FROM data_jenis_perangkat";
                                    $jenis_result = $koneksi->query($jenis_query);
                                    while ($jenis = $jenis_result->fetch_assoc()) {
                                        echo '<option value="' . $jenis['id_data_jenis_perangkat'] . '">' . htmlspecialchars($jenis['nama_jenis_perangkat']) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Merek -->
                            <div class="mb-3">
                                <label for="tambah_merek" class="form-label">Merek</label>
                                <input type="text" id="tambah_merek" name="merek" class="form-control"
                                    placeholder="Masukkan merek" required>
                            </div>

                            <!-- Kondisi -->
                            <div class="mb-3">
                                <label for="tambah_kondisi" class="form-label">Kondisi</label>
                                <input type="text" id="tambah_kondisi" name="kondisi" class="form-control"
                                    placeholder="Masukkan kondisi" required>
                            </div>

                            <!-- Tahun Peroleh -->
                            <div class="mb-3">
                                <label for="tambah_tahun_peroleh" class="form-label">Tahun Peroleh</label>
                                <input type="number" id="tambah_tahun_peroleh" name="tahun_peroleh" class="form-control"
                                    min="2000" max="<?= date('Y'); ?>" required>
                            </div>

                            <!-- Tanggal Masuk -->
                            <div class="mb-3">
                                <label for="tambah_tanggal_masuk" class="form-label">Tanggal Masuk</label>
                                <input type="date" id="tambah_tanggal_masuk" name="tanggal_masuk" class="form-control"
                                    required>
                            </div>

                            <!-- Submit Button -->
                            <div class="text-end">
                                <button type="submit" class="btn btn-success">Tambah Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Edit Data Perangkat -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editDataModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editDataModalLabel">Edit Data Perangkat</h5>
                        <button type="button" class="btn-close text-dark" id="closeEditModal" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="editForm" method="POST" action="proses/data_perangkat/edit.php">
                            <!-- ID Perangkat (Hidden) -->
                            <input type="hidden" id="edit_id" name="id_data_perangkat">

                            <!-- Nama Perangkat -->
                            <div class="mb-3">
                                <label for="edit_nama_perangkat" class="form-label">Nama Perangkat</label>
                                <input type="text" id="edit_nama_perangkat" name="nama_perangkat" class="form-control"
                                    required>
                            </div>

                            <!-- Jenis Perangkat (Dropdown) -->
                            <div class="mb-3">
                                <label for="edit_id_jenis_perangkat" class="form-label">Jenis Perangkat</label>
                                <select id="edit_id_jenis_perangkat" name="id_jenis_perangkat" class="form-select"
                                    required>
                                    <option value="" disabled selected>Pilih Jenis Perangkat</option>
                                    <?php
                                    // Ambil data jenis perangkat dari database
                                    $jenis_query = "SELECT id_data_jenis_perangkat, nama_jenis_perangkat FROM data_jenis_perangkat";
                                    $jenis_result = $koneksi->query($jenis_query);
                                    while ($jenis = $jenis_result->fetch_assoc()) {
                                        echo '<option value="' . $jenis['id_data_jenis_perangkat'] . '">' . htmlspecialchars($jenis['nama_jenis_perangkat']) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Merek -->
                            <div class="mb-3">
                                <label for="edit_merek" class="form-label">Merek</label>
                                <input type="text" id="edit_merek" name="merek" class="form-control" required>
                            </div>

                            <!-- Kondisi -->
                            <div class="mb-3">
                                <label for="edit_kondisi" class="form-label">Kondisi</label>
                                <input type="text" id="edit_kondisi" name="kondisi" class="form-control" required>
                            </div>

                            <!-- Tahun Peroleh -->
                            <div class="mb-3">
                                <label for="edit_tahun_peroleh" class="form-label">Tahun Peroleh</label>
                                <input type="number" id="edit_tahun_peroleh" name="tahun_peroleh" class="form-control"
                                    required>
                            </div>

                            <!-- Tanggal Masuk -->
                            <div class="mb-3">
                                <label for="edit_tanggal_masuk" class="form-label">Tanggal Masuk</label>
                                <input type="date" id="edit_tanggal_masuk" name="tanggal_masuk" class="form-control"
                                    required>
                            </div>

                            <!-- Submit Button -->
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <script>
            function openEditModal(id, nama_perangkat, id_jenis_perangkat, merek, kondisi, tahun_peroleh, tanggal_masuk) {
                // Set nilai ke dalam field modal
                document.getElementById('edit_id').value = id;
                document.getElementById('edit_nama_perangkat').value = nama_perangkat;
                document.getElementById('edit_id_jenis_perangkat').value = id_jenis_perangkat;
                document.getElementById('edit_merek').value = merek;
                document.getElementById('edit_kondisi').value = kondisi;
                document.getElementById('edit_tahun_peroleh').value = tahun_peroleh;
                document.getElementById('edit_tanggal_masuk').value = tanggal_masuk;

                // Tampilkan modal
                let editModal = new bootstrap.Modal(document.getElementById('editModal'));
                editModal.show();
            }
        </script>

    </div>

    <!-- akhir pop up -->


    <?php include_once 'fitur/js.php'; ?>
</body>

</html>

</html>