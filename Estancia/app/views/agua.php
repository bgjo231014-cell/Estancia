<?php include(__DIR__ . '/partials/header.php'); ?>

<div class="container mt-4">

  <!-- ===================== -->
  <!--   SECCIÓN DESCARGAS   -->
  <!-- ===================== -->
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Registros de Descarga y Calidad del Agua</h4>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAgregarRegistro">
      Agregar Registro
    </button>
  </div>

  <!-- Campo de búsqueda por mes -->
  <div class="row mb-3">
    <div class="col-md-6">
        <div class="input-group">
            <span class="input-group-text">Búsqueda por mes y año</span>
            <input type="month" id="searchInput" class="form-control" 
                   placeholder="Buscar por mes en ambas tablas...">
        </div>
        <small class="form-text text-muted mt-1">
            La búsqueda se aplicará automáticamente a ambas tablas
        </small>
    </div>
  </div>

  <!-- TABLA DE REGISTROS DE AGUA -->
  <table class="table table-striped text-center align-middle">
    <thead class="table-success">
      <tr>
        <th style="display:none;">ID</th>
        <th>Periodo</th>
        <th>m³ Descargados</th>
        <th>DBO (mg/L)</th>
        <th>SST (mg/L)</th>
        <th>NT (mg/L)</th>
        <th>Per cápita</th>
        <th>Total Cuatri</th>
        <th>Total Anual</th>
        <th>Fecha</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($registros_agua)): ?>
        <?php foreach ($registros_agua as $r): ?>
          <tr>
            <th style="display:none;"><?= $r['id'] ?></th>
            <td><?= $r['periodo_mensual'] ?></td>
            <td><?= $r['metros_cubicos_descargados'] ?></td>
            <td><?= $r['dbo_mg_l'] ?></td>
            <td><?= $r['sst_mg_l'] ?></td>
            <td><?= $r['nt_mg_l'] ?></td>
            <td><?= $r['percapita'] ?></td>
            <td><?= $r['total_cuatri'] ?></td>
            <td><?= $r['total_metros_cubicos_descargados'] ?></td>
            <td><?= $r['fecha_creacion'] ?></td>
            <td>
              <button class="btn btn-warning btn-sm btnEditarRegistro"
                data-id="<?= $r['id'] ?>"
                data-periodo="<?= $r['periodo_mensual'] ?>"
                data-mc="<?= $r['metros_cubicos_descargados'] ?>"
                data-dbo="<?= $r['dbo_mg_l'] ?>"
                data-sst="<?= $r['sst_mg_l'] ?>"
                data-nt="<?= $r['nt_mg_l'] ?>"
                data-percap="<?= $r['percapita'] ?>"
                data-bs-toggle="modal" data-bs-target="#modalEditarRegistro">Editar</button>

              <a href="index.php?view=agua&action=eliminarRegistro&id=<?= $r['id'] ?>" 
                 class="btn btn-danger btn-sm"
                 onclick="return confirm('¿Eliminar este registro?');">Eliminar</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="11" class="text-center">No hay registros de agua.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <hr class="my-5">

  <!-- TABLA DE CONSUMOS -->
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Registros de Consumo, Costos y Riego</h4>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAgregarConsumo">Agregar Consumo</button>
  </div>

  <table id="tablaConsumo" class="table table-striped text-center align-middle">
    <thead class="table-info">
      <tr>
        <th style="display:none;">ID</th>
        <th>Mes</th>
        <th>m³ Consumidos</th>
        <th>Costo</th>
        <th>Per cápita</th>
        <th>Cuatrimestral</th>
        <th>Consumo de agua para riego (m³)</th>
        <th>Total m³</th>
        <th>Total Costo</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($consumos_agua)): ?>
        <?php foreach ($consumos_agua as $c): ?>
          <tr>
            <td style="display:none;"><?= $c['id'] ?></td>
            <td><?= $c['mes'] ?></td>
            <td><?= $c['metros_cubicos'] ?></td>
            <td><?= $c['costo'] ?></td>
            <td><?= $c['percapita'] ?></td>
            <td><?= $c['cuatrimestral'] ?></td>
            <td><?= $c['consumo_agua_riego'] ?></td>
            <td><?= $c['total_metros_cubicos'] ?></td>
            <td><?= $c['total_costo'] ?></td>
            <td>
              <button class="btn btn-warning btn-sm btnEditarConsumo"
                data-id="<?= $c['id'] ?>"
                data-mes="<?= $c['mes'] ?>"
                data-mc="<?= $c['metros_cubicos'] ?>"
                data-costo="<?= $c['costo'] ?>"
                data-percap="<?= $c['percapita'] ?>"
                data-cuatrimestral="<?= $c['cuatrimestral'] ?>"
                data-riego="<?= $c['consumo_agua_riego'] ?>"
                data-totalm="<?= $c['total_metros_cubicos'] ?>"
                data-totalc="<?= $c['total_costo'] ?>"
                data-bs-toggle="modal" data-bs-target="#modalEditarConsumo">Editar</button>

              <a href="index.php?view=agua&action=eliminarConsumo&id=<?= $c['id'] ?>" 
                 class="btn btn-danger btn-sm"
                 onclick="return confirm('¿Eliminar este consumo?');">Eliminar</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="10" class="text-center">No hay consumos registrados.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <!-- MODALES -->

</div>

<?php include(__DIR__ . '/partials/footer.php'); ?>

<script src="public/javascript/aguas.js"></script>
<script>
  // Llenar modal de edición Registro
  document.querySelectorAll('.btnEditarRegistro').forEach(btn => {
    btn.addEventListener('click', () => {
      document.getElementById('edit_id_registro').value = btn.dataset.id;
      document.getElementById('edit_periodo').value = btn.dataset.periodo;
      document.getElementById('edit_mc').value = btn.dataset.mc;
      document.getElementById('edit_dbo').value = btn.dataset.dbo;
      document.getElementById('edit_sst').value = btn.dataset.sst;
      document.getElementById('edit_nt').value = btn.dataset.nt;
      document.getElementById('edit_percap').value = btn.dataset.percap;
    });
  });

  // Llenar modal de edición Consumo
  document.querySelectorAll('.btnEditarConsumo').forEach(btn => {
    btn.addEventListener('click', () => {
      document.getElementById('edit_id_consumo').value = btn.dataset.id;
      document.getElementById('edit_mes').value = btn.dataset.mes;
      document.getElementById('edit_mc_consumo').value = btn.dataset.mc;
      document.getElementById('edit_costo').value = btn.dataset.costo;
      document.getElementById('edit_percap_consumo').value = btn.dataset.percap;
    });
  });
</script>
