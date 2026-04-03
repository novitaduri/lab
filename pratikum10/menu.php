<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laboratorium Histopatologi</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    html, body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      min-height: 100vh;
      overflow-x: hidden;
    }

    /* Banner atas */
    .top-banner {
      width: 100%;
      height: 150px;
      background: url('https://img.pikbest.com/ai/illus_our/20230427/a64e2b4e227e3f5443bc6ba5dbed024b.jpg')
        no-repeat center center;
      background-size: cover;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .top-banner h1 {
      color: white;
      font-size: 30px;
      text-shadow: 2px 2px 7px black;
    }

    /* Logo navbar */
    .navbar-brand img {
      width: 45px;
      height: 45px;
      border-radius: 50%;
    }

    /* Latar konten */
    .content-bg {
      background: url('https://i.pinimg.com/736x/11/73/e9/1173e93561a405a55407a93292436c77.jpg')
        no-repeat center center fixed;
      background-size: cover;
      padding: 25px;
      padding-top: 100px; /* beri jarak supaya tidak tertutup navbar */
    }

    /* FRAME GLOSSY TRANSPARAN */
    .frame-wrapper {
      backdrop-filter: blur(15px) saturate(180%);
      -webkit-backdrop-filter: blur(15px) saturate(180%);
      background: rgba(255, 255, 255, 0.25);
      border-radius: 18px;
      padding: 10px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.4);
    }

    iframe {
      width: 100%;
      border: none;
      border-radius: 15px;
      background: transparent;
      overflow: hidden !important;
      min-height: 500px;
    }

    /* Tambahan untuk fixed navbar */
    body {
      padding-top: 70px; /* memberi ruang agar konten tidak tertutup */
    }
  </style>

  <!-- AUTO RESIZE IFRAME -->
  <script>
    function autoResize() {
      const iframe = document.getElementsByName('framemenu')[0];
      if (!iframe) return;
      try {
        const doc = iframe.contentWindow.document;
        iframe.style.height = doc.body.scrollHeight + "px";
      } catch (e) {}
    }
    setInterval(autoResize, 300);
  </script>

</head>
<body>

<!-- Banner -->
<!-- Banner -->
<div class="top-banner">
  <div class="overlay">
    <h1>Laboratorium Histopatologi</h1>
    <p>Pelayanan Profesional & Akurat untuk Pemeriksaan Jaringan dan Sel</p>
  </div>
</div>

<style>
/* Banner Simpel & Modern */
.top-banner {
  position: relative;
  width: 100%;
  height: 250px;
  background: linear-gradient(135deg, #00c6ff, #0072ff); /* gradien modern */
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  border-bottom-left-radius: 25px;
  border-bottom-right-radius: 25px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.3);
}

.overlay {
  position: relative;
  z-index: 1;
  text-align: center;
  color: white;
  padding: 0 20px;
  animation: fadeInUp 1s ease forwards;
}

.overlay h1 {
  font-size: 2.8rem;
  margin-bottom: 10px;
  font-weight: 700;
  text-shadow: 1px 1px 8px rgba(0,0,0,0.5);
}

.overlay p {
  font-size: 1.1rem;
  text-shadow: 1px 1px 6px rgba(0,0,0,0.4);
}

/* Animasi FadeInUp */
@keyframes fadeInUp {
  0% {opacity:0; transform: translateY(20px);}
  100% {opacity:1; transform: translateY(0);}
}

@media (max-width: 768px) {
  .overlay h1 { font-size: 2rem; }
  .overlay p { font-size: 0.95rem; }
}
</style>

  <!-- Navbar Fixed -->
  <nav class="navbar navbar-expand-sm navbar-dark bg-dark fixed-top">
    <div class="container-fluid">


      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="mynavbar">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link active" href="home.php" target="framemenu">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="pendaftaran.php" target="framemenu">Pendaftaran</a></li>
          <li class="nav-item"><a class="nav-link" href="hasil.php" target="framemenu">Hasil</a></li>
          <li class="nav-item"><a class="nav-link" href="datasendiri.php" target="framemenu">Data Pribadi</a></li>
          <li class="nav-item"><a class="nav-link" href="kontak.php" target="framemenu">Tentang</a></li>
        </ul>

        <form class="d-flex me-2" role="search">
          <input class="form-control me-2" type="search" placeholder="Search">
          <button class="btn btn-outline-light" type="submit">Search</button>
        </form>

        <a href="index.php" class="btn btn-danger">Logout</a>
      </div>
    </div>
  </nav>

  <!-- GLOSSY FRAME UNTUK KONTEN -->

    <div class="frame-wrapper">
      <iframe name="framemenu" src="home.php"></iframe>
    </div>
  </div>

</body>
</html>
