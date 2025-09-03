<div class="col-12" id="load_data">
    <?php
    include '../../../../keamanan/koneksi.php';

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
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    No</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    ID Perangkat</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    Nama Perangkat</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    Jenis Perangkat</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    Merek</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    Kondisi</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    Tahun Peroleh</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                    Tanggal Masuk</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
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