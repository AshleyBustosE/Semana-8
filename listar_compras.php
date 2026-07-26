<?php
require_once("seguridad.php");
require_once("conexion.php");

$sql = "SELECT
            compra.id_compra,
            cliente.nombre AS cliente,
            producto.nombre AS producto,
            compra.cantidad,
            compra.total,
            compra.fecha
        FROM compra
        INNER JOIN cliente
            ON compra.id_cliente = cliente.id_cliente
        INNER JOIN producto
            ON compra.id_producto = producto.id_producto
        ORDER BY compra.fecha DESC";

$stmt = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Compras Registradas</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

<header>
    <h1>Compras Registradas</h1>
</header>

<nav>
    <a href="index.php">Inicio</a>
    <a href="compras.php">Nueva Compra</a>
</nav>

<div class="contenedor">

    <table>
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Total</th>
            <th>Fecha</th>
        </tr>

        <?php while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>

        <tr>
            <td><?= $fila["id_compra"] ?></td>
            <td><?= $fila["cliente"] ?></td>
            <td><?= $fila["producto"] ?></td>
            <td><?= $fila["cantidad"] ?></td>
            <td>$<?= number_format($fila["total"], 0, ",", ".") ?></td>
            <td><?= $fila["fecha"] ?></td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>