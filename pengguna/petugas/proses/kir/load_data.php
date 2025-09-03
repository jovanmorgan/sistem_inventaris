 <div class="col-12" id="load_data">
     <?php
        include '../../../../keamanan/koneksi.php';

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

                                         <form action="export/kir_pdf" method="GET" style="display: inline-block;">
                                             <input type="hidden" name="id" value="<?php echo $row['id_kir']; ?>">
                                             <button type="submit" class="btn btn-primary btn-sm m-1">
                                                 <i class="fas fa-print"></i> Cetak Label Inventaris
                                             </button>
                                         </form>

                                         <form action="export/kir_excel" method="GET" style="display: inline-block;">
                                             <input type="hidden" name="id_kir" value="<?php echo $row['id_kir']; ?>">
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