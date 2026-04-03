<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laboratorium Histopatologi - Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #d7efff, #f3fbff);
      font-family: 'Poppins', sans-serif;
      color: #003049;
    }
    header h1 { font-weight: 700; color: #023e8a; text-shadow: 1px 1px 6px rgba(255,255,255,0.6); text-align:center; padding: 40px 20px 10px;}
    header p { text-align:center; color: #0077b6; font-size: 18px; margin-top: 8px; font-weight: 500; }

    .nav-link { color: #fff !important; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; padding: 12px 28px; border-radius: 25px; transition: all 0.3s ease; }
    .nav-link:hover, .nav-link.active { background-color: rgba(255,255,255,0.25); color: #e0f7fa !important; }

    h3,h4 { color: #023e8a; font-weight: 700; }
    p, li { color: #023047; font-size: 15px; line-height: 1.6; }

    .card { background: #ffffff; border-radius: 20px; border: none; box-shadow: 0 8px 24px rgba(0,0,0,0.1); transition: all .3s ease; overflow: hidden; }
    .card:hover { transform: translateY(-8px); box-shadow: 0 12px 30px rgba(0,0,0,0.2); }

    .btn-primary { background: linear-gradient(90deg, #0096c7, #00b4d8); border: none; border-radius: 25px; padding: 8px 20px; transition: 0.3s ease; }
    .btn-primary:hover { background: linear-gradient(90deg, #0077b6, #023e8a); transform: translateY(-2px); }

    footer { text-align: center; color: #023047; margin-top: 50px; padding: 25px; background-color: #caf0f8; border-top: 3px solid #0096c7; font-weight: 500; }

    @media (max-width: 768px) { .nav-link { padding: 10px 15px; font-size: 14px; } }
  </style>
</head>
<body>

<?php include 'header.php'; ?>

<!-- ===== KONTEN HOME ===== -->
<div class="container mt-5">
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card p-3 text-center">
        <div class="d-flex justify-content-center">
          <img src="https://cdn-icons-png.flaticon.com/512/2966/2966484.png" alt="Lab Icon" width="120" class="img-fluid">
        </div>
        <div class="card-body">
          <h4 class="mb-3">Profil Laboratorium</h4>
          <p>Laboratorium Histopatologi menyediakan layanan pemeriksaan jaringan dan sel untuk membantu diagnosis penyakit secara akurat dan cepat.</p>
          <p>Kami menggunakan peralatan modern dan metode mutakhir agar hasil analisis lebih presisi serta dapat diandalkan.</p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card p-4">
        <h3 class="text-center mb-3">Visi & Misi</h3>
        <h4>Visi</h4>
        <p>Menjadi laboratorium rujukan yang unggul dalam pelayanan pemeriksaan histopatologi berbasis teknologi modern dan berintegritas.</p>

        <h4>Misi</h4>
        <ol>
          <li>Memberikan layanan pemeriksaan jaringan yang cepat dan tepat.</li>
          <li>Meningkatkan kualitas SDM laboratorium yang profesional.</li>
          <li>Mengembangkan riset dan inovasi dalam bidang histopatologi.</li>
          <li>Menjamin mutu hasil pemeriksaan dengan sistem kendali kualitas.</li>
        </ol>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card p-4">
        <h3 class="text-center mb-3">Layanan Kami</h3>
        <ol>
          <li>Pemeriksaan histopatologi rutin jaringan dan biopsi.</li>
          <li>Pemeriksaan sitologi cairan tubuh.</li>
          <li>Analisis imunohistokimia.</li>
          <li>Pembuatan preparat mikroskopik berkualitas tinggi.</li>
          <li>Konsultasi hasil pemeriksaan oleh dokter spesialis patologi anatomi.</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<footer class="mt-5">
  <p>© 2025 Laboratorium Histopatologi | Semua Hak Dilindungi</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
