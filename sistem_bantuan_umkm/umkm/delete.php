<?php
require_once __DIR__ . '/../config/database.php'; require_once __DIR__ . '/../includes/functions.php'; require_login();
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php');exit;} verify_csrf();
$id=(int)($_POST['id']??0);$st=$pdo->prepare('DELETE FROM umkm WHERE id=?');$st->execute([$id]);flash('success','Data UMKM berhasil dihapus.');header('Location: index.php');exit;
