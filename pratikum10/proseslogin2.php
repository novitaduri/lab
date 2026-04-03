<?php 
session_start();
include_once('koneksi.php');

if (isset($_POST['email']) && isset($_POST['pswd'])) {

    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $pswd  = mysqli_real_escape_string($koneksi, $_POST['pswd']);

    /* =====================================================
       LOGIN KHUSUS ADMIN
       Email: ranicantik@gmail.com
       Password: admin123
    ====================================================== */
    if ($email === "ranicantik@gmail.com" && $pswd === "admin123") {

        $_SESSION['admin'] = true;
        $_SESSION['nama']  = "Administrator";

        echo '<div class="alert alert-success alert-dismissible fade show">
                <strong>Admin Login!</strong> Selamat datang Administrator.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';

        echo "<script>setTimeout(function(){ window.location.href='menuadmin.php'; }, 700);</script>";
        exit();
    }

    // ===========================
    //  LOGIN USER BIASA (DATABASE)
    // ===========================

    $sql = "SELECT * FROM loginpasien WHERE email='$email' AND password='$pswd'";
    $query = mysqli_query($koneksi, $sql);

    if ($query && mysqli_num_rows($query) > 0) {

        $data = mysqli_fetch_assoc($query);

        // SIMPAN DATA PENTING KE SESSION
        $_SESSION['email'] = $data['email'];
        $_SESSION['nik']   = $data['nik'];
        $_SESSION['nama']  = $data['nama'];

        echo '<div class="alert alert-success alert-dismissible fade show">
                <strong>Success!</strong> Selamat datang ' . $data['nama'] . '.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';

        echo "<script>setTimeout(function(){ window.location.href='menu.php'; }, 700);</script>";

    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show">
                <strong>Gagal!</strong> Email atau password salah.
                <button type="button" class="btn-close" onclick="window.history.back()"></button>
              </div>';
    }
}
?>
