<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laboratorium - Login Sistem</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body {
      background: linear-gradient(to right, #1e3c72, #2a5298);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: "Poppins", sans-serif;
    }

    .login-container {
      background: rgba(255, 255, 255, 0.95);
      padding: 40px 50px;
      border-radius: 20px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
      width: 100%;
      max-width: 420px;
      animation: fadeIn 1s ease;
    }

    .login-container img {
      border-radius: 50%;
      width: 120px;
      height: 120px;
      object-fit: cover;
      margin-bottom: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .login-container h2 {
      font-weight: 600;
      color: #1e3c72;
    }

    .btn-login {
      background: linear-gradient(to right, #1e3c72, #2a5298);
      border: none;
      color: #fff;
      font-weight: 500;
      border-radius: 10px;
      width: 100%;
      padding: 10px;
      transition: all 0.3s ease;
    }

    .btn-login:hover {
      transform: scale(1.05);
      background: linear-gradient(to right, #2a5298, #1e3c72);
    }
    .btn-daftar {
      margin-top: 20px;
      background: linear-gradient(to right, #1e3c72, #2a5298);
      border: none;
      color: #fff;
      font-weight: 500;
      border-radius: 10px;
      width: 100%;
      padding: 10px;
      transition: all 0.3s ease;
    }

    .btn-daftar:hover {
      transform: scale(1.05);
      background: linear-gradient(to right, #2a5298, #1e3c72);
    }
    label {
      font-weight: 500;
      color: #333;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>

<body>

  <div class="login-container text-center">
    <!-- ALERT -->
    <?php if (isset($alert) && $alert != "") echo $alert; ?>

    <img src="image/lab.png" alt="Logo Laboratorium">
    <h2>Login Laboratorium Histopatologi</h2>
    <p class="text-muted mb-4">Silakan masuk untuk melanjutkan</p>

    <form method="post" action="proseslogin2.php">
      <div class="mb-3 text-start">
        <label for="email">Email</label>
        <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email anda" required autocomplete="off">
      </div>

      <div class="mb-4 text-start">
        <label for="pwd">Password</label>
        <input type="password" class="form-control" id="pwd" name="pswd" placeholder="Masukkan password" required>
      </div>

      <button type="submit" class="btn-login">Masuk</button>
      <a href="daftar.php" class="btn-daftar btn btn-primary">Daftar</a>

    </form>
  </div>

</body>
</html>
