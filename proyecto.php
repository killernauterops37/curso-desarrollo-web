<?php
require "conectar.php";


$prioridad = $_POST['prioridad'];
$id_empresa = $_POST['id_empresa'];

$sql = "SELECT p.nombre_proyecto, p.prioridad, em.nombre_empresa
        FROM proyectos p
        INNER JOIN empresas em ON p.id_empresa = em.id_empresa
        WHERE p.prioridad = :prioridad AND p.id_empresa = :id_empresa";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(":prioridad", $prioridad);
$stmt->bindParam(":id_empresa", $id_empresa);
$stmt->execute();

$arreglo = ["data" => []];
while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $arreglo["data"][] = $fila;
}
echo json_encode($arreglo, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>