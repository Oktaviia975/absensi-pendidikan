<?php
// Membuka koneksi database SQLite
$db = new SQLite3('absensi.db');

// Membuat tabel jika belum ada, dengan kolom sesuai form
$query = "CREATE TABLE IF NOT EXISTS absensi (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nama TEXT NOT NULL,
    nim TEXT NOT NULL,
    status TEXT NOT NULL,
    tanggal TEXT NOT NULL
)";
$db->exec($query);

echo "Database connected successfully!<br>";
echo "Table checked/created successfully!<br>";
?>
