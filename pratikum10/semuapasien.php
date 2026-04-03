<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['nik'])) {
    die("Akses ditolak! Anda harus login terlebih dahulu.");
}

$nik = $_SESSION['nik'];

// Ambil semua data pasien
$sql = "SELECT * FROM loginpasien ORDER BY nama ASC";
$q   = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laboratorium - Data Pasien</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    .btn-edit {
      background: linear-gradient(to right, #1e3c72, #2a5298);
      border: none;
      color: #fff;
      font-weight: 500;
      border-radius: 10px;
      width: 150px;
      padding: 10px;
      transition: all 0.3s ease;
    }
    .btn-edit:hover {
      transform: scale(1.05);
      background: linear-gradient(to right, #2a5298, #1e3c72);
    }
  </style>
</head>
<body>
<div class="container mt-4">

    <h3 class="text-center mb-4">📋 Data Semua Pasien</h3>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Keluhan</th>
                
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            while($data = mysqli_fetch_assoc($q)) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $data['nama']; ?></td>
                <td><?= $data['jeniskelamin']; ?></td>
                <td><?= $data['keluhan']; ?></td>
                <td>
                    <a href="datapasien.php?nik=<?= $data['nik']; ?>" class="btn-edit btn btn-primary">Lihat</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</div>
</body>
</html>
