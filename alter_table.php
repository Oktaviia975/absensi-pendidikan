<?php
$db = new SQLite3('absensi.db');

// Tambahkan kolom baru "status" ke tabel absensi
$db->exec("ALTER TABLE absensi ADD COLUMN status TEXT");

echo "Kolom 'status' berhasil ditambahkan!";
?>
