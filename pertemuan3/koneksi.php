<?php
session_start();

$koneksi = mysqli_connect("localhost", "root", "", "dbphp");

// Check connection
if (mysqli_connect_errno()) {
    echo "❌ Koneksi database gagal: " . mysqli_connect_error();
} else {
    // echo "✅ Koneksi ke database berhasil!";
}
?>