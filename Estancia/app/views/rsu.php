<?php 
// Para que los meses y fechas salgan en español
setlocale(LC_TIME, 'es_ES.UTF-8', 'es_ES', 'Spanish_Spain');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión RSU - CECAM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/rsu.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<header class="bg-success text-white text-center py-3">
    <h3>CECAM - Gestión de Residuos Sólidos Urbanos (RSU)</h3>
</header>

<div class="container mt-4">
    <!-- ENCABEZADO -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Registros de Residuos Sólidos</h4>
        <div class="d-flex gap-2">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAgregar">
                ➕ Agregar Registro
            </button>
            <a href="index.php?view=dashboard" class="btn btn-secondary">
                📊 Regresar al Panel
            </a>
        </div>
    </div>

    <!-- BUSCADOR -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="input-group search-container">
                <span class="input-group-text">🔍</span>
                <input type="month" id="searchInput" class="form-control" placeholder="Buscar por mes...">
            </div>
        </div>
    </div>

    <!-- TABLA 1: MATERIALES RECICLADOS (DIVIDIDA EN DOS) -->
    <div class="section-header">
        Materiales Reciclados por Mes
    </div>

    <!-- PRIMERA TABLA: HASTA ALUMINIO -->
    <div class="tabla-container">
        <table class="table table-striped text-center align-middle tabla-rsu tabla-rsu-1">
            <thead class="table-success">
                <tr>
                    <th>Mes</th>
                    <th>Papel</th>
                    <th>Periódico</th>
                    <th>Toallas</th>
                    <th>Cartón</th>
                    <th>PET</th>
                    <th>Otros Plásticos</th>
                    <th>Vidrio</th>
                    <th>Aluminio</th>
                </tr>
            </thead>
          <tbody>
    <?php foreach ($registros as $r): ?>
    <tr data-mes="<?= $r['mes'] ?>">
        <td><strong><?= $r['mes'] ?></strong></td>
        <td><?= number_format($r['papel_kg'], 2) ?> kg</td>
        <td><?= number_format($r['periodico_kg'], 2) ?> kg</td>
        <td><?= number_format($r['toalla_manos_kg'], 2) ?> kg</td>
        <td><?= number_format($r['carton_kg'], 2) ?> kg</td>
        <td><?= number_format($r['pet_kg'], 2) ?> kg</td>
        <td><?= number_format($r['otros_plasticos_kg'], 2) ?> kg</td>
        <td><?= number_format($r['vidrio_kg'], 2) ?> kg</td>
        <td><?= number_format($r['aluminio_kg'], 2) ?> kg</td>
    </tr>
    <?php endforeach; ?>
</tbody>
        </table>
    </div>

    <!-- SEGUNDA TABLA: HOJALATA, FIERRO, TOTAL, FECHA, ACCIONES -->
    <div class="tabla-container mt-3">
        <table class="table table-striped text-center align-middle tabla-rsu tabla-rsu-2">
            <thead class="table-success">
                <tr>
                    <th>Hojalata</th>
                    <th>Fierro</th>
                    <th>Total Mes</th>
                    <th>Fecha Registro</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registros as $r): ?>
                <tr data-mes="<?= date('Y-m', strtotime($r['mes'])) ?>">
                    <td><?= number_format($r['hojalata_kg'], 2) ?> kg</td>
                    <td><?= number_format($r['fierro_kg'], 2) ?> kg</td>
                    <td>
                        <span class="badge-total">
                            <?= number_format($r['total_registro'], 2) ?> kg
                        </span>
                    </td>
                    <td><small><?= strftime('%d de %B de %Y', strtotime($r['fecha_creacion'])) ?></small></td>
                    <td>
                        <div class="btn-group-vertical btn-group-sm">
                            <button class="btn btn-warning btn-sm btnEditar"
                                data-id="<?= $r['id'] ?>"
                                data-mes="<?= date('Y-m-d', strtotime($r['mes'])) ?>"
                                data-papel_kg="<?= $r['papel_kg'] ?>"
                                data-periodico_kg="<?= $r['periodico_kg'] ?>"
                                data-toalla_manos_kg="<?= $r['toalla_manos_kg'] ?>"
                                data-carton_kg="<?= $r['carton_kg'] ?>"
                                data-pet_kg="<?= $r['pet_kg'] ?>"
                                data-otros_plasticos_kg="<?= $r['otros_plasticos_kg'] ?>"
                                data-vidrio_kg="<?= $r['vidrio_kg'] ?>"
                                data-aluminio_kg="<?= $r['aluminio_kg'] ?>"
                                data-hojalata_kg="<?= $r['hojalata_kg'] ?>"
                                data-fierro_kg="<?= $r['fierro_kg'] ?>"
                                data-bs-toggle="modal" data-bs-target="#modalEditar">
                                 Editar
                            </button>
                            <a href="index.php?view=rsu&action=eliminar&id=<?= $r['id'] ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('¿Estás seguro de eliminar este registro?');">
                                 Eliminar
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- TABLA 2: MÉTRICAS Y ESTADÍSTICAS (SIN % NI EFICIENCIA) -->
    <div class="section-header mt-5">
         Métricas Ambientales y Acumulados
    </div>
    <div class="tabla-container">
        <table class="table table-striped text-center align-middle tabla-metricas">
            <thead class="table-info">
                <tr>
                    <th>Mes</th>
                    <th>Total del Mes</th>
                    <th>Total Cuatrimestre</th>
                    <th>kg CO₂/persona/cuatrimestre</th>
                    <th>Tn cuatrimestre</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $totalGeneral = 0;
                foreach ($registros as $r) {
                    $totalGeneral += $r['total_registro'];
                }
                foreach ($registros as $r): ?>
                <tr data-mes="<?= date('Y-m', strtotime($r['mes'])) ?>">
                    <td><strong><?= ucfirst(strftime('%B %Y', strtotime($r['mes']))) ?></strong></td>
                    <td>
                        <span class="badge bg-primary">
                            <?= number_format($r['total_registro'], 2) ?> kg
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-success">
                            <?= number_format($r['total_cuatrimestre'], 2) ?> kg
                        </span>
                    </td>
                    <td>
                        <span class="badge-co2">
                            <?= number_format($r['kg_co2_persona_cuatrimestre'], 2) ?> kg CO₂
                        </span>
                    </td>
                    <td>
                        <span class="badge-toneladas">
                            <?= number_format($r['tn_cuatrimestre'], 2) ?> tn
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="table-dark">
                <tr>
                    <td><strong>TOTAL GENERAL</strong></td>
                    <td><strong><?= number_format($totalGeneral, 2) ?> kg</strong></td>
                    <td>-</td>
                    <td>-</td>
                    <td><strong><?= number_format($totalGeneral / 1000, 2) ?> tn</strong></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- RESUMEN DE IMPACTO AMBIENTAL -->
    <div class="impacto-container mt-4">
        <div class="row">
            <div class="col-md-3">
                <div class="impacto-card total-reciclado">
                    <div class="impacto-icon"></div>
                    <div class="impacto-content">
                        <h3><?= number_format($totalGeneral, 2) ?> kg</h3>
                        <p>Total Reciclado</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="impacto-card co2-evitado">
                    <div class="impacto-icon"></div>
                    <div class="impacto-content">
                        <h3><?= number_format($totalGeneral / 2.5, 2) ?> kg</h3>
                        <p>CO₂ Evitado</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="impacto-card toneladas">
                    <div class="impacto-icon"></div>
                    <div class="impacto-content">
                        <h3><?= number_format($totalGeneral / 1000, 2) ?> tn</h3>
                        <p>En Toneladas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="impacto-card registros">
                    <div class="impacto-icon"></div>
                    <div class="impacto-content">
                        <h3><?= count($registros) ?></h3>
                        <p>Registros</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- GRÁFICA -->
    <div class="grafica-container fade-in mt-5">
        <div class="grafica-header">
            <h4>Distribución de Materiales Reciclados</h4>
            <p>Análisis visual de los residuos por tipo</p>
        </div>
        
        <div class="grafica-wrapper">
            <canvas id="graficaMateriales"></canvas>
        </div>
    </div>
</div>

<!-- MODAL AGREGAR -->
<div class="modal fade" id="modalAgregar" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="index.php?view=rsu&action=crear" class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Agregar Registro RSU</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Mes</label>
                        <input type="date" class="form-control" name="mes" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Papel (kg)</label>
                        <input type="number" step="0.01" class="form-control" name="papel_kg" min="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Periódico (kg)</label>
                        <input type="number" step="0.01" class="form-control" name="periodico_kg" min="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Toallas de Manos (kg)</label>
                        <input type="number" step="0.01" class="form-control" name="toalla_manos_kg" min="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Cartón (kg)</label>
                        <input type="number" step="0.01" class="form-control" name="carton_kg" min="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">PET (kg)</label>
                        <input type="number" step="0.01" class="form-control" name="pet_kg" min="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Otros Plásticos (kg)</label>
                        <input type="number" step="0.01" class="form-control" name="otros_plasticos_kg" min="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Vidrio (kg)</label>
                        <input type="number" step="0.01" class="form-control" name="vidrio_kg" min="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Aluminio (kg)</label>
                        <input type="number" step="0.01" class="form-control" name="aluminio_kg" min="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Hojalata (kg)</label>
                        <input type="number" step="0.01" class="form-control" name="hojalata_kg" min="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Fierro (kg)</label>
                        <input type="number" step="0.01" class="form-control" name="fierro_kg" min="0">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-success">Guardar</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDITAR -->
<div class="modal fade" id="modalEditar" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="index.php?view=rsu&action=editar" class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">Editar Registro RSU</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="edit_id">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Mes</label>
                        <input type="date" class="form-control" name="mes" id="edit_mes" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Papel (kg)</label>
                        <input type="number" step="0.01" class="form-control" name="papel_kg" id="edit_papel_kg" min="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Periódico (kg)</label>
                        <input type="number" step="0.01" class="form-control" name="periodico_kg" id="edit_periodico_kg" min="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Toallas de Manos (kg)</label>
                        <input type="number" step="0.01" class="form-control" name="toalla_manos_kg" id="edit_toalla_manos_kg" min="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Cartón (kg)</label>
                        <input type="number" step="0.01" class="form-control" name="carton_kg" id="edit_carton_kg" min="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">PET (kg)</label>
                        <input type="number" step="0.01" class="form-control" name="pet_kg" id="edit_pet_kg" min="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Otros Plásticos (kg)</label>
                        <input type="number" step="0.01" class="form-control" name="otros_plasticos_kg" id="edit_otros_plasticos_kg" min="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Vidrio (kg)</label>
                        <input type="number" step="0.01" class="form-control" name="vidrio_kg" id="edit_vidrio_kg" min="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Aluminio (kg)</label>
                        <input type="number" step="0.01" class="form-control" name="aluminio_kg" id="edit_aluminio_kg" min="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Hojalata (kg)</label>
                        <input type="number" step="0.01" class="form-control" name="hojalata_kg" id="edit_hojalata_kg" min="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Fierro (kg)</label>
                        <input type="number" step="0.01" class="form-control" name="fierro_kg" id="edit_fierro_kg" min="0">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-warning">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="public/javascript/rsu.js"></script>
</body>
</html>
