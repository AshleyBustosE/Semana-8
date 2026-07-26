<?php

require_once("seguridad.php");
require_once("conexion.php");

$clientes = $conexion->query("SELECT * FROM CLIENTE");
$productos = $conexion->query("SELECT * FROM PRODUCTO");

?>

<!DOCTYPE html>

<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registrar Compra</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>
    <header>
        <h1>Registrar Compra</h1>
    </header>

    <nav>
        <a href="index.php">Inicio</a>
        <a href="listar_compras.php">Ver Compras</a>
    </nav>

    <div class="contenedor">
        <form action="guardar_compra.php" method="POST">
            <label>Cliente</label>
            <select name="id_cliente" required>
                <?php
                while ($cliente = $clientes->fetch(PDO::FETCH_ASSOC)) {
                ?>

                    <option value="<?= $cliente["id_cliente"] ?>">
                        <?= $cliente["nombre"] ?>
                    </option>

                <?php
                }
                ?>
            </select>

            <label>Producto</label>
            <select name="id_producto" id="producto" required>
                <?php
                $productos->execute();
                while ($producto = $productos->fetch(PDO::FETCH_ASSOC)) {
                ?>
                    <option
                        value="<?= $producto["id_producto"] ?>"
                        data-precio="<?= $producto["precio"] ?>">
                        <?= $producto["nombre"] ?>
                        ($<?= $producto["precio"] ?>)
                    </option>
                <?php
                }
                ?>
            </select>

            <label>Cantidad</label>
            <input
                type="number"
                name="cantidad"
                id="cantidad"
                value="1"
                min="1"
                required>

            <label>Total</label>

            <input
                type="number"
                step="0.01"
                name="total"
                id="total"
                readonly>
            <button>
                Registrar Compra
            </button>
        </form>
    </div>

    <script>
        const producto = document.getElementById("producto");
        const cantidad = document.getElementById("cantidad");
        const total = document.getElementById("total");

        function calcular() {
            let precio = producto.options[producto.selectedIndex].dataset.precio;
            total.value = (precio * cantidad.value).toFixed(2);
        }

        producto.addEventListener("change", calcular);
        cantidad.addEventListener("input", calcular);

        calcular();
    </script>

</body>

</html>