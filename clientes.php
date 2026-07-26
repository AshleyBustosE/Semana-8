<?php
require_once("seguridad.php");
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registrar Cliente</title>
    <link rel="stylesheet" href="css/estilos.css">
    <script src="js/validaciones.js"></script>
</head>

<body>
    <header>
        <h1>Registrar Cliente</h1>
    </header>

    <nav>
        <a href="index.php">Inicio</a>
        <a href="listar_clientes.php">Ver Clientes</a>
    </nav>

    <div class="contenedor">
        <form
            action="guardar_cliente.php"
            method="POST"
            onsubmit="return validarCliente();">
            <label>Nombre</label>
            <input
                type="text"
                name="nombre"
                id="nombre">

            <label>Correo Electrónico</label>

            <input
                type="email"
                name="email"
                id="email">

            <label>Dirección</label>

            <input
                type="text"
                name="direccion"
                id="direccion">

            <button>
                Guardar Cliente
            </button>
        </form>
    </div>
</body>
</html>