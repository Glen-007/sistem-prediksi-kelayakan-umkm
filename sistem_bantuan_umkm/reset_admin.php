
<?php
$pdo = new PDO(
    "mysql:host=localhost;dbname=db_bantuan_umkm;charset=utf8mb4",
    "root",
    ""
);

$username = "admin123";
$passwordBaru = "Admin123!";

$hash = password_hash($passwordBaru, PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    "UPDATE admin SET password = ? WHERE username = ?"
);

$stmt->execute([$hash, $username]);

if ($stmt->rowCount() > 0) {
    echo "Password admin berhasil direset!";
} else {
    echo "Password tidak berubah. Periksa username admin.";
}
?>
