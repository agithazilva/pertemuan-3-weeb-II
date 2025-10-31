<?php
include 'koneksi.php';

// ambil id dari URL
$id = $_GET['id'];

// ambil data produk berdasarkan id
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM tb_produk WHERE id_produk='$id'"));

// kalau tombol update diklik
if (isset($_POST['update'])) {
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga_produk'];

    // update data produk
    mysqli_query($koneksi, "UPDATE tb_produk SET nama_produk='$nama', harga_produk='$harga' WHERE id_produk='$id'");

    // kembali ke halaman produk
    header("location: produk.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Produk</title>
    <link href="css/styles.css" rel="stylesheet" />
</head>
<body class="sb-nav-fixed">
    <div class="container mt-5">
        <h2>Ubah Data Produk</h2>
        <form method="POST">
            <div class="mb-3">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" value="<?= $data['nama_produk']; ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Harga Produk</label>
                <input type="number" name="harga_produk" value="<?= $data['harga_produk']; ?>" class="form-control" required>
            </div>
            <button type="submit" name="update" class="btn btn-warning">Update</button>
            <a href="produk.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>
