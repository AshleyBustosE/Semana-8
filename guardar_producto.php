<?php
require_once("seguridad.php");
require_once("conexion.php");

$nombre = $_POST["nombre"];
$descripcion = $_POST["descripcion"];
$precio = $_POST["precio"];
$stock = $_POST["stock"];

// Insertar el producto en la base de datos
$sql = "INSERT INTO PRODUCTO (nombre, descripcion, precio, stock)
        VALUES (?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);
$stmt->execute([
    $nombre,
    $descripcion,
    $precio,
    $stock
]);

header("Location: listar_productos.php");
exit();