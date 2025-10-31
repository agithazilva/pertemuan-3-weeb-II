<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("location: login.php");
    exit;
}

// Hapus data penjualan
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM tb_penjualan WHERE id_penjualan='$id'");
    header("location: penjualan.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penjualan</title>
    <link href="css/styles.css" rel="stylesheet" />
</head>
<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="index.php">Aplikasi Kasir</a>
        <ul class="navbar-nav ms-auto me-3 me-lg-4">
            <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <div id="layoutSidenav">
        <!-- Sidebar -->
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <a class="nav-link" href="index.php">Dashboard</a>
                        <a class="nav-link" href="pelanggan.php">Pelanggan</a>
                        <a class="nav-link" href="produk.php">Produk</a>
                        <a class="nav-link active" href="penjualan.php">Penjualan</a>
                    </div>
                </div>
            </nav>
        </div>

        <!-- Content -->
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4 mt-4">
                    <h1 class="mt-4">Data Penjualan</h1>
                    <a href="tambah_penjualan.php" class="btn btn-primary mb-3">+ Tambah Penjualan</a>

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Nama Pelanggan</th>
                                <th>Total Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $query = mysqli_query($koneksi, "SELECT * FROM tb_penjualan");
                            while ($data = mysqli_fetch_assoc($query)) {
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $data['tanggal_penjualan']; ?></td>
                                <td><?= $data['nama_pelanggan']; ?></td>
                                <td>Rp <?= number_format($data['total_harga']); ?></td>
                                <td>
                                    <a href="detail_penjualan.php?id=<?= $data['id_penjualan']; ?>" class="btn btn-info btn-sm">Detail</a>
                                    <a href="penjualan.php?hapus=<?= $data['id_penjualan']; ?>" onclick="return confirm('Yakin ingin hapus?')" class="btn btn-danger btn-sm">Hapus</a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
