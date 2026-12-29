<?php require 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $st = $pdo->prepare('INSERT INTO mahasiswa (nim, nama, jurusan) VALUES (?, ?, ?)');
    $st->execute([trim($_POST['nim']), trim($_POST['nama']), trim($_POST['jurusan'])]);
    header('Location: index.php'); exit;
} ?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Tambah Data</title>
<style>body{font-family:Arial;max-width:500px;margin:30px auto;padding:0 15px}
input{width:100%;padding:8px;margin:4px 0 12px;box-sizing:border-box}
button{padding:8px 14px;border:0;border-radius:4px;background:#1f3864;color:#fff;cursor:pointer}</style></head>
<body>
<h2>Tambah Data</h2>
<form method="post">
NIM<input name="nim" required>
Nama<input name="nama" required>
Jurusan<input name="jurusan" required>
<button>Simpan</button> <a href="index.php">Batal</a>
</form>
</body></html>
