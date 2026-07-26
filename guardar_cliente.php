<?php

require_once("seguridad.php");
require_once("conexion.php");

$nombre = $_POST["nombre"];
$email = $_POST["email"];
$direccion = $_POST["direccion"];

$sql = "INSERT INTO CLIENTE (nombre, email, direccion) VALUES (?, ?, ?)";

$stmt = $conexion->prepare($sql);
$stmt->execute([
    $nombre,
    $email,
    $direccion
]);

header("Location: listar_clientes.php");
exit();
?>