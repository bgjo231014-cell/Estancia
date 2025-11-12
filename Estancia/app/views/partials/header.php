<?php
// Inicia sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Variables de sesión
$usuario = $_SESSION['usuario'] ?? null;
$usuario_id   = $usuario['idUsuario'] ?? $usuario['id'] ?? null;
$usuario_tipo = $usuario['idRol'] ?? $usuario['tipo'] ?? null; // 1=admin, 2=personal, 3=invitado
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CECAM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/main.css">
</head>
<body>

<!-- HEADER -->
<header class="d-flex justify-content-between align-items-center p-3 bg-success text-white">
    <!-- Parte izquierda: Logo / Texto -->
    <div class="logo">
        <h3 class="m-0">CECAM</h3>
    </div>

    <!-- Parte derecha: Botones -->
    <div class="header-buttons">
        <a href="index.php?view=redes" class="btn btn-outline-light btn-sm me-2">Redes sociales</a>
        <a href="index.php?view=conocemas" class="btn btn-outline-light btn-sm me-2">Conoce más</a>


        <?php if ($usuario_id): ?>
            <!-- Usuario logueado -->
            <a href="index.php?view=descargas" class="btn btn-outline-light btn-sm me-2">Descargas</a>

            <?php if (in_array($usuario_tipo, [1, 2]) || in_array($usuario_tipo, ['admin', 'personal'])): ?>
                <!-- ✅ Nueva opción: Gestiones -->
                <a href="index.php?view=dashboard_admin" class="btn btn-outline-light btn-sm me-2">Gestiones</a>
            <?php endif; ?>


            <a href="index.php?controller=Login&action=logout" class="btn btn-outline-light btn-sm">Cerrar Sesión</a>
        <?php else: ?>
            <!-- Usuario no logueado -->
            <a href="#" class="btn btn-outline-light btn-sm me-2 disabled" title="Inicia sesión para acceder">Descargas</a>
            <a href="index.php?view=login" class="btn btn-outline-light btn-sm">Iniciar Sesión</a>
        <?php endif; ?>
    </div>
</header>

<!-- Contenido principal -->
<main class="container mt-4">
