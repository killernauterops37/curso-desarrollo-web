<?php
require "conectar.php";
$name = $_POST['nombre_empresa'];
$sql = "INSERT INTO empresas (nombre_empresa) VALUES (:nombre_empresa)";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(":nombre_empresa", $name);
$stmt->execute();

echo json_encode(["ok" => true], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>