<?php
session_start();

// Pastikan nik tersimpan sewaktu login
if (!isset($_SESSION['nik'])) {
    die("Akses ditolak. Anda harus login terlebih dahulu.");
}

$nik = $_SESSION['nik'];

if (
    isset($_POST['keluhan']) &&
    isset($_POST['riwayatdulu']) &&
    isset($_POST['riwayatkeluarga']) &&
    isset($_POST['alergi']) &&
    isset($_POST['pengobatan']) &&
    isset($_POST['jenispemeriksaan'])
) {

    include_once('koneksi.php');

    $keluhan            = $_POST['keluhan'] ?? '';
    $riwayatdulu        = $_POST['riwayatdulu'] ?? '';
    $riwayatkeluarga    = $_POST['riwayatkeluarga'] ?? '';
    $alergi             = $_POST['alergi'] ?? '';
    $pengobatan         = $_POST['pengobatan'] ?? '';
    $jenispemeriksaan   = $_POST['jenispemeriksaan'] ?? '';

    $sql = "UPDATE loginpasien SET 
                keluhan='$keluhan',
                riwayatdulu='$riwayatdulu',
                riwayatkeluarga='$riwayatkeluarga',
                alergi='$alergi',
                pengobatan='$pengobatan',
                jenispemeriksaan='$jenispemeriksaan'
            WHERE nik = '$nik'";

    $q = mysqli_query($koneksi, $sql);

    if ($q) {
    echo '
     <div class="alert alert-success alert-dismissible fade show" role="alert">
         <strong>Berhasil!</strong> Data pasien telah disimpan ke database.
     </div>';
    echo "
    <script>
        setTimeout(function() {
            window.location.href = 'datasendiri.php';
        }, 2000);
    </script>
    ";}
   } else {
       echo '
       <div class="alert alert-danger alert-dismissible fade show" role="alert">
           <strong>Gagal!</strong> Data gagal disimpan: ' . mysqli_error($koneksi) . '
       </div>
       ';
   }
?>
