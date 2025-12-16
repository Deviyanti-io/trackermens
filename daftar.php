<?php
session_start();

// Jika sudah login, langsung ke depan.php
if (isset($_SESSION['nama'])) {
  header("Location: depan.php");
  exit;
}

// Jika form dikirim
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $nama = trim($_POST['nama']);

  if (!empty($nama)) {
    $_SESSION['nama'] = $nama;

    // Optional: Simpan ke database
    $conn = new mysqli("localhost", "root", "", "mycycle"); // sesuaikan
    if ($conn->connect_error) {
      die("Koneksi gagal: " . $conn->connect_error);
    }

    // Cek apakah nama sudah ada
    $stmt = $conn->prepare("SELECT nama FROM pengguna WHERE nama = ?");
    $stmt->bind_param("s", $nama);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 0) {
      // Jika belum ada, simpan ke database
      $stmt = $conn->prepare("INSERT INTO pengguna (nama) VALUES (?)");
      $stmt->bind_param("s", $nama);
      $stmt->execute();
    }

    $stmt->close();
    $conn->close();

    header("Location: depan.php");
    exit;
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Daftar MyCycle</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #ffe6f0;
      margin: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      min-height: 100vh;
    }

    header {
      width: 100%;
      background: #f06292;
      padding: 20px 0;
    }

    .header-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .header-container h1 {
      margin: 0;
      color: #fff;
      font-size: 24px;
    }

    nav a {
      margin: 0 15px;
      text-decoration: none;
      color: #fff;
      font-weight: bold;
    }

    .container {
      background: white;
      padding: 2rem;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(214, 51, 108, 0.3);
      width: 100%;
      max-width: 400px;
      text-align: center;
      margin-top: 2rem;
    }

    h1 {
      color: #d6336c;
      margin-bottom: 1.5rem;
    }

    label {
      display: block;
      margin-top: 1rem;
      color: #d6336c;
      font-weight: 600;
      text-align: left;
    }

    input {
      width: 100%;
      padding: 0.5rem;
      margin-top: 0.3rem;
      border: 2px solid #d6336c;
      border-radius: 6px;
      font-size: 1rem;
    }

    button {
      width: 100%;
      background-color: #ff6fa0;
      color: white;
      padding: 0.75rem;
      border: none;
      border-radius: 8px;
      margin-top: 1.5rem;
      font-size: 1.1rem;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #cc587f;
    }
  </style>
</head>
<body>
  <header>
    <div class="header-container">
      <h1>MyTracker</h1>
      <nav>
        <a href="cover.html">Home</a>
        <a href="daftar.php">Daftar</a>
        <a href="halamanberanda.html">Welcome</a>
        <a href="depan.php">Menu</a>
        <a href="wawasan.html">Siklus</a>
      </nav>
    </div>
  </header>

  <div class="container">
    <h1>Daftar MyCycle</h1>
    <form method="POST">
      <label for="nama">Nama Lengkap</label>
      <input type="text" id="nama" name="nama" required />
      <button type="submit">Masuk</button>
    </form>
  </div>
</body>
</html>
