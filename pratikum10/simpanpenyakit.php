<?php
session_start();

// Pastikan nik tersimpan sewaktu login
if (!isset($_SESSION['nik'])) {
    die("Akses ditolak. Anda harus login terlebih dahulu.");
}

$nik = $_SESSION['nik'];

if (
    isset($_POST['namadokter']) &&
    isset($_POST['namaunit']) &&
    isset($_POST['waktupermintaan']) &&
    isset($_POST['jenissampel']) &&
    isset($_POST['waktupengambilan']) &&
    isset($_POST['metodepengambilan']) &&
    isset($_POST['diagnosis']) &&
    isset($_POST['pemeriksaan'])
) {

    include_once('koneksi.php');

    $namadokter         = $_POST['namadokter'] ?? '';
    $namaunit           = $_POST['namaunit'] ?? '';
    $waktupermintaan    = $_POST['waktupermintaan'] ?? '';
    $jenissampel        = $_POST['jenissampel'] ?? '';
    $waktupengambilan   = $_POST['waktupengambilan'] ?? '';
    $metodepengambilan  = $_POST['metodepengambilan'] ?? '';
    $diagnosis          = $_POST['diagnosis'] ?? '';
    $pemeriksaan        = $_POST['pemeriksaan'] ?? '';

    $sql = "UPDATE loginpasien SET 
                namadokter='$namadokter',
                namaunit='$namaunit',
                waktupermintaan='$waktupermintaan',
                jenissampel='$jenissampel',
                waktupengambilan='$waktupengambilan',
                metodepengambilan='$metodepengambilan',
                diagnosis='$diagnosis',
                pemeriksaan='$pemeriksaan'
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
            window.location.href = 'datapasien.php';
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
