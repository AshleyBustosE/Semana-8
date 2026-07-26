<?php
require_once("seguridad.php");
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registrar Producto</title>
    <link rel="stylesheet" href="css/estilos.css">
    <script src="js/validaciones.js"></script>
</head>

<body>

<header>
    <h1>Registrar Producto</h1>
</header>

<nav>
    <a href="index.php">Inicio</a>
    <a href="listar_productos.php">Ver Productos</a>
</nav>

<div class="contenedor">

    <form action="guardar_producto.php" method="POST" onsubmit="return validarProducto();">

        <label for="nombre">Nombre</label>
        <input type="text" name="nombre" id="nombre" maxlength="100" required>

        <label for="descripcion">Descripción</label>
        <textarea name="descripcion" id="descripcion" maxlength="500" required></textarea>

        <label for="precio">Precio</label>
        <input type="number" name="precio" id="precio" step="0.01" min="0" required>

        <label for="stock">Stock</label>
        <input type="number" name="stock" id="stock" min="0" required>

        <button type="submit">Guardar Producto</button>

    </form>

</div>

</body>

</html>