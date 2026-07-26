<?php
require_once("seguridad.php");
require_once("conexion.php");

$sql = "SELECT * FROM CLIENTE";
$stmt = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Clientes Registrados</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

<header>
    <h1>Clientes Registrados</h1>
</header>

<nav>
    <a href="index.php">Inicio</a>
    <a href="clientes.php">Nuevo Cliente</a>
</nav>

<div class="contenedor">

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Dirección</th>
        </tr>

        <?php while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>

        <tr>
            <td><?= $fila["id_cliente"] ?></td>
            <td><?= $fila["nombre"] ?></td>
            <td><?= $fila["email"] ?></td>
            <td><?= $fila["direccion"] ?></td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>