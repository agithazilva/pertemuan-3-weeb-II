<?php
include 'koneksi.php';
$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM tb_penjualan WHERE id_penjualan='$id'");
header("location: penjualan.php");
exit;
?>
