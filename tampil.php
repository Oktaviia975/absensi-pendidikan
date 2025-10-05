<?php
include 'database.php'; // pastikan nama file koneksi benar
$result = $db->query("SELECT * FROM absensi");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Absensi Mahasiswa</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #a29bfe, #74b9ff);
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      min-height: 100vh;
    }

    h2 {
      margin-top: 40px;
      color: #2d3436;
      text-align: center;
    }

    table {
      width: 80%;
      max-width: 800px;
      border-collapse: collapse;
      background: #ffffff;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
      border-radius: 10px;
      overflow: hidden;
      margin-top: 20px;
      animation: fadeIn 0.7s ease;
    }

    th, td {
      padding: 12px 16px;
      text-align: center;
      border-bottom: 1px solid #dfe6e9;
    }

    th {
      background-color: #0984e3;
      color: #ffffff;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    tr:nth-child(even) {
      background-color: #f1f2f6;
    }

    tr:hover {
      background-color: #dfe6e9;
      transition: 0.3s;
    }

    td[colspan] {
      color: #636e72;
      font-style: italic;
    }

    a {
      display: inline-block;
      margin: 20px 10px;
      padding: 10px 18px;
      background-color: #00b894;
      color: white;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
      transition: background 0.3s;
    }

    a:hover {
      background-color: #55efc4;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    footer {
      margin-top: auto;
      padding: 15px;
      background-color: #0984e3;
      color: white;
      width: 100%;
      text-align: center;
      font-size: 14px;
    }
  </style>
</head>
<body>
  <h2>📋 Data Absensi Mahasiswa</h2>

  <table>
    <tr>
      <th>No</th>
      <th>Nama</th>
      <th>NIM</th>
      <th>Status</th>
      <th>Tanggal</th>
    </tr>
    <?php
    $no = 1;
    $adaData = false;
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
      $adaData = true;
      echo "<tr>
              <td>{$no}</td>
              <td>" . htmlspecialchars($row['nama']) . "</td>
              <td>" . htmlspecialchars($row['nim']) . "</td>
              <td>" . htmlspecialchars($row['status']) . "</td>
              <td>" . htmlspecialchars($row['tanggal']) . "</td>
            </tr>";
      $no++;
    }

    if (!$adaData) {
      echo "<tr><td colspan='5'>Belum ada data absensi.</td></tr>";
    }
    ?>
  </table>

  <div>
    <a href='index.php'>⬅️ Kembali ke Form</a>
  </div>

  <footer>
    © <?= date("Y") ?> Sistem Absensi Pendidikan | Dibuat dengan 💙 oleh Kamu
  </footer>
</body>
</html>
