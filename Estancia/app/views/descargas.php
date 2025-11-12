<?php
// Inicia sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cargar el header (usa Bootstrap y el nuevo estilo)
include 'partials/header.php';
?>

<div class="container mt-4">
    <div class="text-center">
        <h2 class="text-success mb-3">📁 Descargas disponibles</h2>
        <p class="lead">Aquí podrás acceder a los documentos y reportes ambientales disponibles.</p>
    </div>

    <div class="card shadow-sm mt-4">
        <div class="card-body text-center">
            <p>Actualmente no hay archivos disponibles para descargar.</p>
            <p class="text-muted">Estamos trabajando para agregar nuevo contenido. ¡Vuelve pronto!</p>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>
