<?php
include '../../../keamanan/koneksi.php';

// Tangkap id_kir dari URL
$id = $_GET['id'] ?? 0;
$query = mysqli_query($koneksi, "SELECT * FROM kir WHERE id_kir = '$id'");
$data = mysqli_fetch_assoc($query);

// Ambil data register & tahun
$no_register = $data['nomor_register'] ?? '000000';
$tahun       = $data['tahun_pembelian'] ?? '----';

// Pisahkan angka menjadi per karakter
$no_register_split = str_split($no_register);
$tahun_split       = str_split($tahun);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Label Inventarisasi</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background: #f9f9f9;
        font-family: Arial, sans-serif;
    }

    .inventaris-box {
        border: 2px solid #000;
        padding: 20px;
        width: 450px;
        margin: 40px auto;
        background: #fff;
        position: relative;
        box-shadow: 2px 2px 8px rgba(0, 0, 0, 0.1);
    }

    .inventaris-header {
        text-align: center;
        font-weight: bold;
        font-size: 18px;
        border: 2px solid #000;
        padding: 8px;
        margin-bottom: 15px;
    }

    .inventaris-logo {
        position: absolute;
        top: 20px;
        left: 20px;
        width: 73px;
        height: 73px;
        border: 2px solid #000;
        /* margin: 5px; */
        object-fit: contain;
        background: #fff;
    }

    .label-section {
        display: flex;
        justify-content: space-between;
        margin-top: 15px;
    }

    .label-group {
        flex: 1;
        margin: 0 5px;
    }

    .label-title {
        text-align: center;
        font-weight: bold;
        border: 2px solid #000;
        padding: 5px;
        background: #f1f1f1;
    }

    .inventaris-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 5px;
    }

    .inventaris-table td {
        border: 2px solid #000;
        width: 28px;
        height: 38px;
        text-align: center;
        font-size: 18px;
        font-weight: bold;
        vertical-align: middle;
    }
    </style>
</head>

<body>
    <div id="pdfContent" class="inventaris-box">
        <!-- Logo -->
        <img src="../../../assets/img/logo_dukcapil.png" alt="Logo" class="inventaris-logo">

        <!-- Judul -->
        <div class="inventaris-header">INVENTARISASI<br>BMD</div>

        <!-- Bagian Label & Kotak Angka -->
        <div class="label-section">
            <!-- Register -->
            <div class="label-group">
                <div class="label-title">NO. REGISTER</div>
                <table class="inventaris-table">
                    <tr>
                        <?php foreach ($no_register_split as $digit): ?>
                        <td><?= htmlspecialchars($digit) ?></td>
                        <?php endforeach; ?>
                    </tr>
                </table>
            </div>

            <!-- Tahun -->
            <div class="label-group">
                <div class="label-title">TAHUN</div>
                <table class="inventaris-table">
                    <tr>
                        <?php foreach ($tahun_split as $digit): ?>
                        <td><?= htmlspecialchars($digit) ?></td>
                        <?php endforeach; ?>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="text-center mt-3">
        <button id="downloadPDF" class="btn btn-primary">Download PDF</button>
    </div>

    <!-- html2pdf -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
    <script>
    document.getElementById("downloadPDF").addEventListener("click", function() {
        const element = document.getElementById("pdfContent");
        const opt = {
            margin: 0.5,
            filename: "Label_Inventarisasi.pdf",
            image: {
                type: "jpeg",
                quality: 0.98
            },
            html2canvas: {
                scale: 2
            },
            jsPDF: {
                unit: "cm",
                format: "a4",
                orientation: "portrait"
            }
        };
        html2pdf().from(element).set(opt).save();
    });
    </script>
</body>

</html>