<?php include 'koneksi.php'; ?>  <!-- Menghubungkan file ini dengan database melalui koneksi.php -->

<!DOCTYPE html>
<html>

<head>
    <title>Tambah Alumni</title> <!-- Judul halaman -->
    <link rel="stylesheet" href="style.css"> <!-- Memanggil file CSS -->
</head>

<body>
    <h2>Tambah Data Alumni</h2> <!-- Judul besar di halaman -->

    <form method="POST"> <!-- Form untuk mengirim data ke server menggunakan metode POST -->

        <input type="text" name="nama_lengkap" placeholder="Nama_lengkap" required> <!-- Input nama lengkap (wajib diisi) -->
        <input type="number" name="tahun_lulus" placeholder="Tahun Lulus" required> <!-- Input tahun lulus -->
        <input type="text" name="jurusan" placeholder="Jurusan" required> <!-- Input jurusan -->
        <input type="text" name="pekerjaan_saat_ini" placeholder="pekerjaan_saat_ini" required> <!-- Input prkerjaan -->
        <input type="text" name="nomor_telepon" placeholder="nomor_telepon" required> <!-- Input nomor telepon -->
        <input type="text" name="email" placeholder="email" required> <!-- Input emal -->
        <textarea name="alamat" placeholder="Alamat" required></textarea> <!-- Input alamat -->
        <button type="submit" name="submit">Simpan</button> <!-- Tombol untuk menyimpan data -->
    </form>

    <?php
    // Mengecek apakah tombol submit ditekan
    if (isset($_POST['submit'])) {

        // Query untuk memasukkan data form ke tabel 'alumni'
        $sql = "INSERT INTO alumni (nama_lengkap, tahun_lulus, jurusan, pekerjaan_saat_ini, nomor_telepon, email, alamat)
            VALUES ('$_POST[nama_lengkap]', '$_POST[tahun_lulus]', '$_POST[jurusan]', '$_POST[pekerjaan_saat_ini]', '$_POST[nomor_telepon]', '$_POST[email]', '$_POST[alamat]')";

        mysqli_query($conn, $sql); // Menjalankan query ke database

        // Menampilkan pesan berhasil + link kembali
        echo "<p>Data berhasil disimpan! <a href='index.php'>Kembali</a></p>";
    }
    ?>
</body>

</html>