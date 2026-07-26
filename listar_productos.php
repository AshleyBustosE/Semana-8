<?php
require_once("seguridad.php");
require_once("conexion.php");

$sql = "SELECT * FROM PRODUCTO ORDER BY nombre";
$stmt = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Productos Registrados</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

<header>
    <h1>Productos Registrados</h1>
</header>

<nav>
    <a href="index.php">Inicio</a>
    <a href="productos.php">Nuevo Producto</a>
</nav>

<div class="contenedor">

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Stock</th>
        </tr>

        <?php while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>

        <tr>
            <td><?= $fila["id_producto"] ?></td>
            <td><?= $fila["nombre"] ?></td>
            <td><?= $fila["descripcion"] ?></td>
            <td>$<?= number_format($fila["precio"], 0, ",", ".") ?></td>
            <td><?= $fila["stock"] ?></td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>