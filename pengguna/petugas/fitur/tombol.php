<!-- Tombol Tambah dan Ekspor -->
<div class="d-flex justify-content-center mt-3">
    <?php if ($current_page !== 'dasboard') : ?>
        <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahDataModal">
            <i class="fas fa-plus"></i> Tambah Data
        </button>
    <?php endif; ?>
    <!-- <a href="export/<?= htmlspecialchars($current_page) ?>" target="_blank" class="btn btn-secondary mr-3"
        style="margin-left: 10px;">
        <i class="fas fa-file-export ml-3"></i> Export Data
    </a> -->
</div>