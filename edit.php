<?php require 'db.php';
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $st = $pdo->prepare('UPDATE mahasiswa SET nim=?, nama=?, jurusan=? WHERE id=?');
    $st->execute([trim($_POST['nim']), trim($_POST['nama']), trim($_POST['jurusan']), $id]);
    header('Location: index.php'); exit;
}
$st = $pdo->prepare('SELECT * FROM mahasiswa WHERE id=?');
$st->execute([$id]);
$r = $st->fetch();
if (!$r) { http_response_code(404); exit('Data tidak ditemukan.'); } ?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Edit Data</title>
<style>body{font-family:Arial;max-width:500px;margin:30px auto;padding:0 15px}
input{width:100%;padding:8px;margin:4px 0 12px;box-sizing:border-box}
button{padding:8px 14px;border:0;border-radius:4px;background:#1f3864;color:#fff;cursor:pointer}</style></head>
<body>
<h2>Edit Data</h2>
<form method="post">
<input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
NIM<input name="nim" value="<?= e($r['nim']) ?>" required>
Nama<input name="nama" value="<?= e($r['nama']) ?>" required>
Jurusan<input name="jurusan" value="<?= e($r['jurusan']) ?>" required>
<button>Update</button> <a href="index.php">Batal</a>
</form>
</body></html>
