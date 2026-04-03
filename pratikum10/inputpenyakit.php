<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laboratorium Histopatologi - Pendaftaran Pasien</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body {
      background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 30px;
    }

    .card {
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
      border-radius: 25px;
      box-shadow: 0 15px 25px rgba(0, 0, 0, 0.2);
      width: 100%;
      max-width: 700px;
      padding: 40px 50px;
    }

    .header-title {
      text-align: center;
      margin-bottom: 30px;
    }

    .header-title img {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 50%;
      margin: 0 15px;
      box-shadow: 0 5px 10px rgba(0,0,0,0.2);
    }

    .header-title h2 {
      font-weight: 700;
      font-size: 1.4rem;
      color: #0099cc;
      margin-top: 15px;
    }

    .form-control, .form-select {
      border-radius: 15px;
      padding: 12px 18px;
      font-size: 15px;
      border: 1px solid #0099cc;
      transition: all 0.3s ease-in-out;
    }

    .form-control:focus, .form-select:focus {
      border-color: #0078a6;
      box-shadow: 0 0 8px rgba(0, 153, 204, 0.5);
    }

    label {
      font-weight: 600;
      color: #333;
      margin-bottom: 6px;
    }

    button {
      width: 100%;
      padding: 12px;
      border-radius: 25px;
      font-weight: 600;
      background: linear-gradient(45deg, #0099cc, #00c6ff);
      border: none;
      color: #fff;
      transition: all 0.3s;
    }

    button:hover {
      background: linear-gradient(45deg, #0078a6, #00a3d8);
      transform: scale(1.03);
    }

    .footer-text {
      text-align: center;
      margin-top: 20px;
      font-size: 14px;
      color: #555;
    }

    .form-section {
      margin-bottom: 15px;
    }
  </style>
</head>
<body>

  <div class="card">
    <div class="header-title">
      <div class="d-flex justify-content-center align-items-center">
        <img src="https://kemkes.go.id/app_asset/image_content/167420049363ca45ad438f30.09191866.png" alt="Logo Kiri">
        <img src="https://i.pinimg.com/originals/fc/e3/de/fce3dec8d23a523b40aefd9f01149fde.jpg" alt="Logo Kanan">
      </div>
      <h2>Riwayat Kesehatan Pasien<br>Laboratorium Kelompok6</h2>
    </div>

    <form method="post" action="simpanpenyakit.php" enctype="multipart/form-data">
      <div class="form-section">
        <label for="namadokter">Nama Dokter Pengirim</label>
        <input name="namadokter" id="namadokter" type="text" class="form-control" placeholder="Masukkan Nama Anda" required>
      </div>
                                  
<div class="form-section">
  <label for="namaunit">Nama Unit/Fasilitas Kesehatan</label>
  <select name="namaunit" id="namaunit" class="form-select" required>
    <option value="">-- Pilih Jenis Pemeriksaan --</option>
    <option value="Poli Anak">Poli Anak</option>
    <option value="Poli Gigi">Poli Gigi</option>
    <option value="Poli Kandungan">Poli Kandungan</option>
    <option value="Poli Penyakit Dalam">Poli Penyakit Dalam</option>
    <option value="Poli Bedah">Poli Bedah</option>
    <option value="Poli Mata">Poli Mata</option>
    <option value="Poli THT">Poli THT</option>    
    <option value="Poli Kulit & Kelamin">Poli Kulit & Kelamin</option>                              
    <option value="Poli Fisioterapi">Poli Fisioterapi</option>
    <option value="IGD (Instalasi Gawat Darurat) / UGD">IGD (Instalasi Gawat Darurat) / UGD</option>
    <option value="Rawat Inap">Rawat Inap</option>
    <option value="Laboratorium">Laboratorium</option>
    <option value="Radiologi">Radiologi</option>                            
  </select>
</div>

<div class="form-section mb-3">
  <label for="waktupermintaan" class="form-label">Tanggal dan Waktu Permintaan</label>
  <input 
    type="date" 
    id="waktupermintaan" 
    name="waktupermintaan" 
    class="form-control" 
    max="<?php echo date('Y-m-d'); ?>" 
    required
  >
</div>
                                  
      <div class="form-section">
        <label for="jenissampel">Jenis Sampel</label>
        <input name="jenissampel" id="jenissampel" type="text" class="form-control" placeholder="Jenis Sampel" required>
      </div>
                             
<div class="form-section mb-3">
  <label for="waktupengambilan" class="form-label">Tanggal & Waktu Pengambilan</label>
  <input 
    type="date" 
    id="waktupengambilan" 
    name="waktupengambilan" 
    class="form-control" 
    max="<?php echo date('Y-m-d'); ?>" 
    required
  >
</div>
      <div class="form-section">
        <label for="metodepengambilan">Metode Pengambilan</label>
        <input name="metodepengambilan" id="metodepengambilan" type="text" class="form-control" placeholder="Metode Pengambilan" required>
      </div>
                                  
      <div class="form-section">
        <label for="diagnosis">Diagnosis Klinis</label>
        <input name="diagnosis" id="diagnosis" type="text" class="form-control" placeholder="Diagnosis Klinis/Suspek Penyakit" required>
      </div>                            

      <div class="form-section">
        <label for="pemeriksaan">Pemeriksaan yang Diminta</label>
        <input name="pemeriksaan" id="pemeriksaan" type="text" class="form-control" placeholder="Pemeriksaan yang Diminta" required>
      </div>  
      <button type="submit" name="submit">Simpan Data Pasien</button>

      <div class="footer-text">
        © 2025 Laboratorium Kelompok6 | Data pasien dijamin kerahasiaannya
      </div>
    </form>
  </div>

</body>
</html>
