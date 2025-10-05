<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Absensi Mahasiswa</title>
  <style>
    /* Gaya dasar halaman */
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #74b9ff, #a29bfe);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    /* Kotak form */
    .container {
      background: #ffffff;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.2);
      width: 350px;
      text-align: center;
    }

    h2 {
      color: #2d3436;
      margin-bottom: 25px;
    }

    label {
      display: block;
      text-align: left;
      font-weight: bold;
      color: #2d3436;
      margin-top: 15px;
    }

    input[type="text"], select {
      width: 100%;
      padding: 10px;
      margin-top: 6px;
      border: 1px solid #b2bec3;
      border-radius: 8px;
      box-sizing: border-box;
      transition: all 0.3s ease;
    }

    input[type="text"]:focus, select:focus {
      border-color: #0984e3;
      box-shadow: 0 0 5px rgba(9, 132, 227, 0.5);
      outline: none;
    }

    button {
      margin-top: 25px;
      width: 100%;
      padding: 10px;
      background-color: #0984e3;
      border: none;
      border-radius: 8px;
      color: white;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    button:hover {
      background-color: #74b9ff;
    }

    .links {
      margin-top: 20px;
    }

    .links a {
      text-decoration: none;
      color: #6c5ce7;
      font-weight: bold;
      transition: color 0.3s;
    }

    .links a:hover {
      color: #341f97;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Form Absensi Mahasiswa</h2>
    <form action="proses.php" method="POST">
      <label>Nama:</label>
      <input type="text" name="nama" required>

      <label>NIM:</label>
      <input type="text" name="nim" required>

      <label>Status Kehadiran:</label>
      <select name="status" required>
        <option value="Hadir">Hadir</option>
        <option value="Tidak Hadir">Tidak Hadir</option>
      </select>

      <button type="submit">Simpan</button>
    </form>

    <div class="links">
      <a href="tampil.php">📋 Lihat Data Absensi</a>
    </div>
  </div>
</body>
</html>
