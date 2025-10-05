<?php
// Buka koneksi database
$db = new SQLite3('absensi.db');

// Ambil data dari form
$nama = $_POST['nama'];
$nim = $_POST['nim'];
$status = $_POST['status'];
$tanggal = date("Y-m-d H:i:s"); // tanggal otomatis saat input

// Siapkan query insert
$stmt = $db->prepare("INSERT INTO absensi (nama, nim, status, tanggal) VALUES (:nama, :nim, :status, :tanggal)");
$stmt->bindValue(':nama', $nama, SQLITE3_TEXT);
$stmt->bindValue(':nim', $nim, SQLITE3_TEXT);
$stmt->bindValue(':status', $status, SQLITE3_TEXT);
$stmt->bindValue(':tanggal', $tanggal, SQLITE3_TEXT);

// Eksekusi query
$result = $stmt->execute();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Hasil Absensi</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #74b9ff, #a29bfe);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .container {
      background: #ffffff;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.2);
      width: 380px;
      text-align: center;
      animation: fadeIn 0.6s ease;
    }

    h2 {
      color: #2d3436;
      margin-bottom: 20px;
    }

    .success {
      color: #00b894;
      font-weight: bold;
    }

    .error {
      color: #d63031;
      font-weight: bold;
    }

    .info {
      background-color: #dfe6e9;
      border-radius: 10px;
      padding: 10px;
      margin-top: 10px;
      text-align: left;
      font-size: 14px;
    }

    a {
      display: inline-block;
      margin: 10px;
      padding: 10px 18px;
      background-color: #0984e3;
      color: white;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
      transition: background 0.3s;
    }

    a:hover {
      background-color: #74b9ff;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(-15px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>📋 Hasil Absensi</h2>

    <?php if ($result): ?>
      <p class="success">✅ Data absensi berhasil disimpan!</p>

      <div class="info">
        <strong>Nama:</strong> <?= htmlspecialchars($nama) ?><br>
        <strong>NIM:</strong> <?= htmlspecialchars($nim) ?><br>
        <strong>Status:</strong> <?= htmlspecialchars($status) ?><br>
        <strong>Waktu:</strong> <?= htmlspecialchars($tanggal) ?>
      </div>

    <?php else: ?>
      <p class="error">❌ Gagal menyimpan data!</p>
      <p><?= htmlspecialchars($db->lastErrorMsg()) ?></p>
    <?php endif; ?>

    <div>
      <a href="index.php">⬅️ Kembali</a>
      <a href="tampil.php">📊 Lihat Data</a>
    </div>
  </div>
</body>
</html>
