<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM tb_penjualan WHERE id_penjualan='$id'"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Penjualan</title>
    <link href="css/styles.css" rel="stylesheet" />
</head>
<body class="sb-nav-fixed">
    <div class="container mt-5">
        <h2>Detail Penjualan</h2>
        <table class="table table-bordered">
            <tr>
                <th>ID Penjualan</th>
                <td><?= $data['id_penjualan']; ?></td>
            </tr>
            <tr>
                <th>Tanggal Penjualan</th>
                <td><?= $data['tanggal_penjualan']; ?></td>
            </tr>
            <tr>
                <th>Nama Pelanggan</th>
                <td><?= $data['nama_pelanggan']; ?></td>
            </tr>
            <tr>
                <th>Total Harga</th>
                <td>Rp <?= number_format($data['total_harga']); ?></td>
            </tr>
        </table>
        <a href="penjualan.php" class="btn btn-secondary">Kembali</a>
    </div>
</body>
</html>
