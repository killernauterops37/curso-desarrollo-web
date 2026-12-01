<?php
require "conectar.php";
$nombre_proyecto = $_POST['nombre_proyecto'];
$id_estado_proyecto = $_POST['id_estado_proyecto'];
$id_encargado = $_POST['id_encargado'];
$date = $_POST['fecha_inicio'];
$id_empresa = $_POST['id_empresa'];
$prioridad = $_POST['prioridad'];

$sql = "INSERT INTO proyectos (nombre_proyecto, id_estado_proyecto, id_encargado, fecha_inicio, id_empresa, prioridad)
        VALUES (:nombre_proyecto, :id_estado_proyecto, :id_encargado, :fecha_inicio, :id_empresa, :prioridad)";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(":nombre_proyecto", $nombre_proyecto);
$stmt->bindParam(":id_estado_proyecto", $id_estado_proyecto);
$stmt->bindParam(":id_encargado", $id_encargado);
$stmt->bindParam(":fecha_inicio", $date);
$stmt->bindParam(":id_empresa", $id_empresa);
$stmt->bindParam(":prioridad", $prioridad);
$stmt->execute();
echo json_encode(["ok" => true], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>