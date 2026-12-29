<?php require 'db.php';
$rows = $pdo->query('SELECT * FROM mahasiswa ORDER BY id DESC')->fetchAll(); ?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>CRUD Mahasiswa</title>
<style>body{font-family:Arial;max-width:800px;margin:30px auto;padding:0 15px}
table{width:100%;border-collapse:collapse}th,td{border:1px solid #ccc;padding:8px;text-align:left}
th{background:#1f3864;color:#fff}a.btn,button{padding:5px 10px;border:0;border-radius:4px;background:#1f3864;color:#fff;text-decoration:none;cursor:pointer}
button.del{background:#c0392b}form{display:inline}</style></head>
<body>
<h2>Data Mahasiswa</h2>
<p><a class="btn" href="tambah.php">+ Tambah Data</a></p>
<table>
<tr><th>No</th><th>NIM</th><th>Nama</th><th>Jurusan</th><th>Aksi</th></tr>
<?php foreach ($rows as $i => $r): ?>
<tr>
<td><?= $i + 1 ?></td><td><?= e($r['nim']) ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['jurusan']) ?></td>
<td><a class="btn" href="edit.php?id=<?= (int)$r['id'] ?>">Edit</a>
<form method="post" action="hapus.php" onsubmit="return confirm('Hapus data ini?')">
<input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="del">Hapus</button></form></td>
</tr>
<?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="5">Belum ada data.</td></tr><?php endif; ?>
</table>
</body></html>
