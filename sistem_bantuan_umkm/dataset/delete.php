<?php
require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../includes/functions.php';require_login();
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php');exit;}verify_csrf();$s=$pdo->prepare('DELETE FROM dataset WHERE id=?');$s->execute([(int)($_POST['id']??0)]);flash('success','Dataset dihapus.');header('Location: index.php');exit;
