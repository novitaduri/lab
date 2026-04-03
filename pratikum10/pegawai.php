<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Dokter & Pegawai Laboratorium</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body {
      font-family: Arial, sans-serif;
      background: url('https://i.pinimg.com/736x/11/73/e9/1173e93561a405a55407a93292436c77.jpg') no-repeat center center fixed;
      background-size: cover;
      padding: 50px 0;
    }

    .container h2 {
      text-align: center;
      margin-bottom: 30px;
      color: #0077b6;
      position: relative;
    }

    .container h2::after {
      content: '';
      width: 60px;
      height: 3px;
      background: #0096c7;
      display: block;
      margin: 8px auto 0 auto;
      border-radius: 2px;
    }

    /* ===== STYLE CARD DOKTER & PEGAWAI ===== */
    .card {
      background: rgba(255, 255, 255, 0.25);
      backdrop-filter: blur(10px) saturate(180%);
      -webkit-backdrop-filter: blur(10px) saturate(180%);
      border-radius: 15px;
      overflow: hidden;
      text-align: center;
      padding: 15px;
      transition: transform 0.3s, box-shadow 0.3s;
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    }

    .card img {
      width: 100%;
      height: 150px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 10px;
      border: 2px solid rgba(255,255,255,0.3);
    }

    .card h4 {
      font-size: 16px;
      color: #023e8a;
      margin-bottom: 5px;
      font-weight: 600;
    }

    .card p {
      font-size: 14px;
      color: #03045e;
      margin-bottom: 0;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 30px rgba(0,0,0,0.35);
    }

    /* Grid spacing */
    .row.g-4 {
      justify-content: center;
    }

    @media (max-width: 768px) {
      .card img {
        height: 130px;
      }
    }

    @media (max-width: 576px) {
      .card img {
        height: 120px;
      }
    }
  </style>
</head>
<body>

<div class="container py-5">

  <!-- ===== DATA DOKTER ===== -->
  <h2>Data Dokter</h2>
  <div class="row g-4 mb-5 justify-content-center">
    <div class="col-md-2 col-sm-4">
      <div class="card">
        <img src="https://i.pinimg.com/1200x/4c/ee/6c/4cee6c22feeb033e76f96c293c48bb0a.jpg" alt="dr. Andi Pratama">
        <h4>dr. Andi Pratama, Sp.PA</h4>
        <p>Spesialis Patologi Anatomi</p>
      </div>
    </div>
    <div class="col-md-2 col-sm-4">
      <div class="card">
        <img src="https://i.pinimg.com/1200x/c6/b4/34/c6b4348bd8c0493b945c5b0ae84875cc.jpg" alt="dr. Siti Rahmawati">
        <h4>dr. Siti Rahmawati, Sp.PA</h4>
        <p>Spesialis Histopatologi</p>
      </div>
    </div>
    <div class="col-md-2 col-sm-4">
      <div class="card">
        <img src="https://i.pinimg.com/736x/b7/20/50/b720508e0877939127924e41fb577a9b.jpg" alt="dr. Rian Saputra">
        <h4>dr. Rian Saputra, M.Biomed</h4>
        <p>Spesialis Anatomi</p>
      </div>
    </div>
    <div class="col-md-2 col-sm-4">
      <div class="card">
        <img src="https://i.pinimg.com/736x/f6/2d/a3/f62da3aacbaf68f5a3853da5a20b3fb0.jpg" alt="dr. Melisa Anggraini">
        <h4>dr. Melisa Anggraini, Sp.PA</h4>
        <p>Spesialis Mikroskopik</p>
      </div>
    </div>
    <div class="col-md-2 col-sm-4">
      <div class="card">
        <img src="https://i.pinimg.com/736x/86/c5/fd/86c5fd973bbce56c60d6747e592913db.jpg" alt="dr. Fajar Nugraha">
        <h4>dr. Fajar Nugraha, Ph.D</h4>
        <p>Spesialis Diagnostik</p>
      </div>
    </div>
  </div>

  <!-- ===== DATA PEGAWAI LAB ===== -->
  <h2>Pegawai Laboratorium</h2>
  <div class="row g-4 justify-content-center">
    <div class="col-md-2 col-sm-4">
      <div class="card">
        <img src="https://i.pinimg.com/1200x/4e/95/92/4e95921ca6781fc472197df34aca9831.jpg" alt="Rizki Amelia">
        <h4>Rizki Amelia, S.Kep</h4>
        <p>Perawat Laboratorium</p>
      </div>
    </div>
    <div class="col-md-2 col-sm-4">
      <div class="card">
        <img src="https://i.pinimg.com/736x/04/c8/b9/04c8b9214951b3d17f406e262f217d0f.jpg" alt="Malik Fajar">
        <h4>Sari Puspita, A.Md.AK</h4>
        <p>Ahli Teknologi Laboratorium Medik</p>
      </div>
    </div>
    <div class="col-md-2 col-sm-4">
      <div class="card">
        <img src="https://i.pinimg.com/736x/d2/fb/92/d2fb92a09fc43eb410442912ca930eb0.jpg" alt="Tiara Sela">
        <h4>Tiara Sela, S.Farm</h4>
        <p>Analis Kimia Klinik</p>
      </div>
    </div>
    <div class="col-md-2 col-sm-4">
      <div class="card">
        <img src="https://i.pinimg.com/1200x/14/d5/9c/14d59c9142e4dc7f7c0cff6383aff328.jpg" alt="Muhammad Farhan">
        <h4>Muhammad Khaikal, A.Md.Kes</h4>
        <p>Teknisi Laboratorium</p>
      </div>
    </div>
    <div class="col-md-2 col-sm-4">
      <div class="card">
        <img src="https://i.pinimg.com/1200x/d9/c7/45/d9c74501cfdbc6e25d538ea93006e137.jpg" alt="Citra Ayu">
        <h4>Citra Ayu, S.Kep.Ns</h4>
        <p>Perawat Spesialis Histologi</p>
      </div>
    </div>
  </div>

</div>

</body>
</html>
