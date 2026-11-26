<?php
$servidor = "localhost\\SQLEXPRESS";
$base     = "curso_web";

try {
    $pdo = new PDO("sqlsrv:Server=$servidor;Database=$base;TrustServerCertificate=yes");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>