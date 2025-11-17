<?php include 'koneksi.php'; ?> <!-- Menghubungkan ke database menggunakan koneksi.php -->

<!DOCTYPE html>
<html>
<head>
    <title>db_alumni_stella</title>
    <link rel="stylesheet" href="style.css"><!-- Menghubungkan ke file CSS untuk styling -->
</head>
<body>
    <h2>Data Alumni Sekolah</h2>
    <a href="tambah.php">+ tambah data</a><!-- Link untuk menambah data baru -->
    <table>
        <tr>
            <!-- Judul kolom pada tabel -->
            <th>Nama_lengkap</th>
            <th>tahun_lulus</th>
            <th>jurusan</th>
            <th>pekerjaan_saat_ini</th>
            <th>nomor_telepon</th>
            <th>email</th>
            <th>alamat</th>
        </tr>

        <?php
        // Mengambil semua data dari tabel alumni
        $result = mysqli_query($conn, "SELECT * FROM alumni");

        // Menampilkan setiap baris data ke dalam tabel HTML
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
        <td>{$row['nama_lengkap']}</td> <!-- Menampilkan nama lengkap -->
        <td>{$row['tahun_lulus']}</td> <!-- Menampilkan tahun lulus -->
        <td>{$row['jurusan']}</td> <!-- Menampilkan jurusan -->
        <td>{$row['pekerjaan_saat_ini']}</td> <!-- Menampilkan pekerjaan saat ini -->
        <td>{$row['nomor_telepon']}</td> <!-- Menampilkan nomor telepom -->
        <td>{$row['email']}</td> <!-- Menampilkan email -->
        <td>{$row['alamat']}</td> <!-- Menampilkan alamat -->
    
        <td>
          <!-- Tombol edit yang mengirim id ke edit.php -->
          <a href='edit.php?id={$row['id']}'>Edit</a> |

          <!-- Tombol hapus dengan konfirmasi sebelum menghapus -->
          <a href='hapus.php?id={$row['id']}' onclick=\"return confirm('Yakin ingin hapus?')\">Hapus</a>
        </td>
      </tr>";
        }
        ?>
    </table>
</body>

</html>