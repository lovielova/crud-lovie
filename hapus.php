<?php require 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $st = $pdo->prepare('DELETE FROM mahasiswa WHERE id=?');
    $st->execute([(int)$_POST['id']]);
}
header('Location: index.php');
