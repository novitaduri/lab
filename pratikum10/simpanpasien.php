<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laboratorium Histopatologi - Simpan Data Pasien</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="container mt-4">
        <?php
        if (isset($_POST['nama'], $_POST['email'], $_POST['password'], $_POST['nik'])) {
            // Ambil data dari form dan amankan
            $nama = htmlspecialchars($_POST['nama']);
            $password = htmlspecialchars($_POST['password']);
            $email = htmlspecialchars($_POST['email']);
            $nik = htmlspecialchars($_POST['nik']);
            $tempatlahir = htmlspecialchars($_POST['tempatlahir']);
            $tanggallahir = htmlspecialchars($_POST['tanggallahir']);
            $jeniskelamin = htmlspecialchars($_POST['jeniskelamin']);
            $alamat = htmlspecialchars($_POST['alamat']);
            $no = htmlspecialchars($_POST['no']);

            // Koneksi database
            include_once('koneksi.php');

            // Query simpan data
            $sql = "INSERT INTO loginpasien (nama, password, email, nik, tempatlahir, tanggallahir, jeniskelamin, alamat, no) 
                    VALUES ('$nama', '$password',  '$email', '$nik', '$tempatlahir', '$tanggallahir', '$jeniskelamin', '$alamat', '$no')";
            $q = mysqli_query($koneksi, $sql);

            if ($q) {
                echo '
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Berhasil!</strong> Data pasien telah disimpan ke database.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" onclick="window.location.href=\'index.php\'"></button>
                </div>';
            } else {
                echo '
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Gagal!</strong> Data gagal disimpan: ' . mysqli_error($koneksi) . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" onclick="window.history.back()"></button>
                </div>';
            }
        } else {
            echo '
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>⚠️ Form belum lengkap!</strong> Silakan isi semua data terlebih dahulu.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" onclick="window.history.back()"></button>
            </div>';
        }
        ?>
    </div>
</body>
</html>
