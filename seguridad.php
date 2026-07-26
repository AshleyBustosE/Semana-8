<?php
// -----------------------------------------------------------------------------
// seguridad.php
// Manejo de sesiones de la Tienda Electrónica
// -----------------------------------------------------------------------------

// Iniciar la sesión
session_start();

// -----------------------------------------------------------------------------
// Regenerar el ID de sesión (protección contra Session Fixation)
// -----------------------------------------------------------------------------
if (!isset($_SESSION["iniciada"])) {
    session_regenerate_id(true);
    $_SESSION["iniciada"] = true;
}

// -----------------------------------------------------------------------------
// Control de tiempo de inactividad (30 minutos)
// -----------------------------------------------------------------------------
$tiempoMaximo = 1800; // 30 minutos

if (isset($_SESSION["ultima_actividad"])) {

    $tiempoTranscurrido = time() - $_SESSION["ultima_actividad"];

    if ($tiempoTranscurrido > $tiempoMaximo) {

        session_unset();
        session_destroy();

        header("Location: index.php?mensaje=sesion_expirada");
        exit();
    }
}

// Actualizar el tiempo de la última actividad
$_SESSION["ultima_actividad"] = time();

// -----------------------------------------------------------------------------
// Crear el carrito si aún no existe
// -----------------------------------------------------------------------------
if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}
?>