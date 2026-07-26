<?php
require_once("seguridad.php");
require_once("conexion.php");

$idProducto = $_POST["id_producto"];
$idCliente = $_POST["id_cliente"];
$cantidad = $_POST["cantidad"];
$total = $_POST["total"];
$fecha = date("Y-m-d");

// Registrar la compra
$sql = "INSERT INTO COMPRA (cantidad, total, fecha, id_producto, id_cliente)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);
$stmt->execute([
    $cantidad,
    $total,
    $fecha,
    $idProducto,
    $idCliente
]);

// Actualizar el stock del producto
$actualizar = "UPDATE PRODUCTO
               SET stock = stock - ?
               WHERE id_producto = ?";

$stmt2 = $conexion->prepare($actualizar);
$stmt2->execute([
    $cantidad,
    $idProducto
]);

header("Location: listar_compras.php");
exit();