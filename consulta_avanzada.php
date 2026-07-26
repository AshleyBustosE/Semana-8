<?php

require_once("seguridad.php");
require_once("conexion.php");

$sql = "
SELECT
cliente.nombre,
COUNT(compra.id_compra) AS compras,
SUM(compra.total) AS total_gastado
FROM cliente
INNER JOIN compra
ON cliente.id_cliente=compra.id_cliente
GROUP BY
cliente.id_cliente,
cliente.nombre
HAVING COUNT(compra.id_compra)>2
ORDER BY compras DESC
";

$stmt = $conexion->query($sql);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Consulta Avanzada</title>
    <link rel="stylesheet"
        href="css/estilos.css">
</head>

<body>
    <header>
        <h1>Clientes Frecuentes</h1>
    </header>

    <nav>
        <a href="index.php">
            Inicio
        </a>

        <a href="listar_compras.php">
            Compras
        </a>
    </nav>

    <div class="contenedor">
        <h2>
            Clientes con más de dos compras
        </h2>

        <table>
            <tr>
                <th>Cliente</th>
                <th>Número de compras</th>
                <th>Total Gastado</th>
            </tr>

            <?php
            while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
            ?>
                <tr>
                    <td>
                        <?= $fila["nombre"] ?>
                    </td>
                    <td>
                        <?= $fila["compras"] ?>
                    </td>
                    <td>
                        $<?= number_format($fila["total_gastado"], 0, ",", ".") ?>
                    </td>
                </tr>

            <?php
            }
            ?>
        </table>
    </div>
</body>
</html>