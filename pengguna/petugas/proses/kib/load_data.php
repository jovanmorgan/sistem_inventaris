 <div class="col-12" id="load_data">
     <?php
        include '../../../../keamanan/koneksi.php';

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

                                         <!-- <form action="export/kib_pdf" method="GET"
                                                    style="display: inline-block;">
                                                    <input type="hidden" name="id"
                                                        value="<?php echo $row['id_kib']; ?>">
                                                    <button type="submit" class="btn btn-primary btn-sm m-1">Cetak
                                                        PDF</button>
                                                </form> -->

                                         <form action="export/kib_excel" method="GET" style="display: inline-block;">
                                             <input type="hidden" name="id_kib" value="<?php echo $row['id_kib']; ?>">
                                             <button type="submit" class="btn btn-success btn-sm m-1">Cetak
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