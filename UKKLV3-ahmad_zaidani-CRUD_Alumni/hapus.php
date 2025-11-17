<?php
include 'koneksi.php'; // Menghubungkan file ini ke database melalui koneksi.php

$id = $_GET['id']; // Mengambil nilai 'id' dari URL menggunakan metode GET

// Menjalankan query SQL untuk menghapus data alumni berdasarkan id yang diterima
mysqli_query($conn, "DELETE FROM alumni WHERE id=$id");

// Setelah data dihapus, halaman dialihkan kembali ke index.php
header("Location: index.php");
?>