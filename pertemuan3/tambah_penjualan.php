<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $tanggal = $_POST['tanggal_penjualan'];
    $pelanggan = $_POST['nama_pelanggan'];
    $total = $_POST['total_harga'];

    mysqli_query($koneksi, "INSERT INTO tb_penjualan (tanggal_penjualan, nama_pelanggan, total_harga) VALUES ('$tanggal','$pelanggan','$total')");
    header("location: penjualan.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penjualan</title>
    <link href="css/styles.css" rel="stylesheet" />
</head>
<body class="sb-nav-fixed">
    <div class="container mt-5">
        <h2>Tambah Penjualan</h2>
        <form method="POST">
            <div class="mb-3">
                <label>Tanggal Penjualan</label>
                <input type="date" name="tanggal_penjualan" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Total Harga</label>
                <input type="number" name="total_harga" class="form-control" required>
            </div>
            <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
            <a href="penjualan.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>
