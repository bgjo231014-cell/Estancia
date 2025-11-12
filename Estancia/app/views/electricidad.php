<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de Electricidad - CECAM</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" 
  rel="stylesheet">
  <link rel="stylesheet" href="public/css/electricidad.css">
</head>
<body>

<header>
  <h3> CECAM - Gestión de Electricidad</h3>
</header>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Registros de Electricidad</h4>
    <button class="btn btn-add" data-bs-toggle="modal" 
    data-bs-target="#modalAgregar">Agregar Registro</button>
  </div>

  <!-- Campo de búsqueda por mes -->
  <div class="row mb-3">
    <div class="col-md-6">
      <div class="input-group">
        <span class="input-group-text"></span>
        <input type="month" id="searchInput" class="form-control" 
        placeholder="Buscar por mes...">
      </div>
    </div>
  </div>

  <table class="table table-striped text-center align-middle" id="tablaElectricidad">
    <thead class="table-success">
      <tr>
        <th>ID</th>
        <th>Mes</th>
        <th>Consumo kW</th>
        <th>Costo</th>
        <th>Consumo Percápita</th>
        <th>ENER SUD1</th>
        <th>ENER SL172</th>
        <th>ENER SCID</th>
        <th>Fecha Registro</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($registros as $r): ?>
      <tr>
        <td><?= $r['id_elec'] ?></td>
        <td><?= $r['mes_elec'] ?></td>
        <td><?= $r['cons_kw_mes_elec'] ?></td>
        <td><?= $r['costo_elec'] ?></td>
        <td><?= $r['cons_percap_elec'] ?></td>
        <td><?= $r['ener_sud1_elec'] ?></td>
        <td><?= $r['ener_sl172_elec'] ?></td>
        <td><?= $r['ener_scid_elec'] ?></td>
        <td><?= $r['created_elec'] ?></td>
        <td>
          <button class="btn btn-warning btn-sm btnEditar"
            data-id="<?= $r['id_elec'] ?>"
            data-mes="<?= $r['mes_elec'] ?>"
            data-kw="<?= $r['cons_kw_mes_elec'] ?>"
            data-costo="<?= $r['costo_elec'] ?>"
            data-percap="<?= $r['cons_percap_elec'] ?>"
            data-sud1="<?= $r['ener_sud1_elec'] ?>"
            data-sl172="<?= $r['ener_sl172_elec'] ?>"
            data-scid="<?= $r['ener_scid_elec'] ?>"
            data-bs-toggle="modal" data-bs-target="#modalEditar">Editar</button>
          <a href="index.php?view=electricidad&action=eliminar&id=<?= $r['id_elec'] ?>" 
             class="btn btn-danger btn-sm"
             onclick="return confirm('¿Eliminar este registro?');">Eliminar</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  
  <!-- Mensaje cuando no hay resultados -->
  <div id="noResults" class="alert alert-warning text-center">
    No se encontraron registros para ese mes.
  </div>
</div>

<!--  Modal Agregar -->
<div class="modal fade" id="modalAgregar" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="index.php?view=electricidad&action=agregar" 
    class="modal-content" id="formAgregar">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Agregar Registro</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2"><input type="date" class="form-control" name="mes_elec" required></div>
        <div class="mb-2"><input type="number" step="0.01" class="form-control" 
        name="cons_kw_mes_elec" placeholder="Consumo kW" min="0"></div>
        <div class="mb-2"><input type="number" step="0.01" class="form-control" 
        name="costo_elec" placeholder="Costo" min="0"></div>
        <div class="mb-2"><input type="number" step="0.01" class="form-control" 
        name="cons_percap_elec" placeholder="Consumo percápita" min="0"></div>
        <div class="mb-2"><input type="number" step="0.01" class="form-control"
         name="ener_sud1_elec" placeholder="ENER SUD1" min="0"></div>
        <div class="mb-2"><input type="number" step="0.01" class="form-control" 
        name="ener_sl172_elec" placeholder="ENER SL172" min="0"></div>
        <div class="mb-2"><input type="number" step="0.01" class="form-control" 
        name="ener_scid_elec" placeholder="ENER SCID" min="0"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" 
        data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-success">Guardar</button>
      </div>
    </form>
  </div>
</div>

<!--  Modal Editar -->
<div class="modal fade" id="modalEditar" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="index.php?view=electricidad&action=editar"
     class="modal-content" id="formEditar">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title">Editar Registro</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id_elec" id="edit_id">
        <div class="mb-2"><input type="date" class="form-control" name="mes_elec" id="edit_mes"></div>
        <div class="mb-2"><input type="number" step="0.01" class="form-control" 
        name="cons_kw_mes_elec" id="edit_kw" placeholder="Consumo kW" min="0"></div>
        <div class="mb-2"><input type="number" step="0.01" class="form-control" 
        name="costo_elec" id="edit_costo" placeholder="Costo" min="0"></div>
        <div class="mb-2"><input type="number" step="0.01" class="form-control" 
        name="cons_percap_elec" id="edit_percap" placeholder="Consumo percápita" min="0"></div>
        <div class="mb-2"><input type="number" step="0.01" class="form-control" 
        name="ener_sud1_elec" id="edit_sud1" placeholder="ENER SUD1" min="0"></div>
        <div class="mb-2"><input type="number" step="0.01" class="form-control"
         name="ener_sl172_elec" id="edit_sl172" placeholder="ENER SL172" min="0"></div>
        <div class="mb-2"><input type="number" step="0.01" class="form-control" 
        name="ener_scid_elec" id="edit_scid" placeholder="ENER SCID" min="0"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-warning">Guardar</button>
      </div>
    </form>
  </div>
</div>

<footer>© 2025 CECAM | Sistema de Gestión Ambiental</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="public/javascript/electricidad.js"></script>
</body>
</html>