<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['nik'])) {
    die("Akses ditolak! Anda harus login terlebih dahulu.");
}

$nik = $_SESSION['nik'];

$sql = "SELECT * FROM loginpasien WHERE nik = '$nik'";
$q   = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($q);

if (!$data) {
    die("Data tidak ditemukan untuk akun ini.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pasien</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .section-title {
            font-size: 22px;
            font-weight: 700;
            color: #1e3c72;
            border-bottom: 2px solid #1e3c72;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }

        .data-label {
            font-size: 18px;
            font-weight: 600;
            color: #2a5298;
        }

        .data-value {
            font-size: 17px;
            margin-bottom: 12px;
        }

        .btn-edit {
            margin-top: 30px;
            background: linear-gradient(to right, #1e3c72, #2a5298);
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 10px;
            width: 100%;
            padding: 12px;
            font-size: 18px;
            transition: 0.3s ease;
        }

        .btn-edit:hover {
            transform: scale(1.05);
        }
    </style>
</head>

<body>
<div class="container mt-4">

<h2 class="text-center mb-4">📋 Data Pasien – <?= $data['nama']; ?></h2>

<div class="row">

    <!-- ------------------- KOLOM KIRI : DATA DIRI ------------------- -->
    <div class="col-md-6">
        <div class="card p-4 shadow-sm mb-4">
            <div class="section-title">Data Diri</div>

            <div class="data-item">
                <div class="data-label">Nama :</div>
                <div class="data-value"><?= $data['nama']; ?></div>
            </div>

            <div class="data-item">
                <div class="data-label">Email :</div>
                <div class="data-value"><?= $data['email']; ?></div>
            </div>

            <div class="data-item">
                <div class="data-label">NIK :</div>
                <div class="data-value"><?= $data['nik']; ?></div>
            </div>

            <div class="data-item">
                <div class="data-label">Tempat Lahir :</div>
                <div class="data-value"><?= $data['tempatlahir']; ?></div>
            </div>

            <div class="data-item">
                <div class="data-label">Tanggal Lahir :</div>
                <div class="data-value"><?= $data['tanggallahir']; ?></div>
            </div>

            <div class="data-item">
                <div class="data-label">Jenis Kelamin :</div>
                <div class="data-value"><?= $data['jeniskelamin']; ?></div>
            </div>

            <div class="data-item">
                <div class="data-label">Alamat :</div>
                <div class="data-value"><?= $data['alamat']; ?></div>
            </div>

            <div class="data-item">
                <div class="data-label">No. Telepon :</div>
                <div class="data-value"><?= $data['no']; ?></div>
            </div>
        </div>
    </div>

    <!-- ------------------- KOLOM KANAN : DATA KESEHATAN ------------------- -->
    <div class="col-md-6">
        <div class="card p-4 shadow-sm mb-4">
            <div class="section-title">Data Kesehatan</div>

            <div class="data-item">
                <div class="data-label">Keluhan :</div>
                <div class="data-value"><?= $data['keluhan']; ?></div>
            </div>

            <div class="data-item">
                <div class="data-label">Riwayat Penyakit Dahulu :</div>
                <div class="data-value"><?= $data['riwayatdulu']; ?></div>
            </div>

            <div class="data-item">
                <div class="data-label">Riwayat Keluarga :</div>
                <div class="data-value"><?= $data['riwayatkeluarga']; ?></div>
            </div>

            <div class="data-item">
                <div class="data-label">Alergi :</div>
                <div class="data-value"><?= $data['alergi']; ?></div>
            </div>

            <div class="data-item">
                <div class="data-label">Pengobatan Saat Ini :</div>
                <div class="data-value"><?= $data['pengobatan']; ?></div>
            </div>

            <div class="data-item">
                <div class="data-label">Jenis Pemeriksaan :</div>
                <div class="data-value"><?= $data['jenispemeriksaan']; ?></div>
            </div>
        </div>
    </div>

</div>

<a href="perubahan.php" class="btn-edit">✏ Edit Data</a>

</div>
</body>
</html>
