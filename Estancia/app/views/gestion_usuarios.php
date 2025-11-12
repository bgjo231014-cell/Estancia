<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión de Usuarios - CECAM</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="public/css/usuarios.css">
</head>
<body>

<header>
  <h3>CECAM - Gestión de Usuarios</h3>
</header>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Lista de Usuarios</h4>
    <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#modalAgregar">Agregar Usuario</button>
  </div>

  <?php if (!empty($_SESSION['mensaje'])): ?>
    <div class="alert alert-info">
      <?= htmlspecialchars($_SESSION['mensaje']); unset($_SESSION['mensaje']); ?>
    </div>
  <?php endif; ?>

  <table class="table table-striped text-center align-middle">
    <thead class="table-success">
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Apellido Paterno</th>
        <th>Apellido Materno</th>
        <th>Teléfono</th>
        <th>Correo</th>
        <th>Rol</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($usuarios)): ?>
        <?php foreach ($usuarios as $u): ?>
        <tr>
          <td><?= htmlspecialchars($u['id'] ?? '') ?></td>
          <td><?= htmlspecialchars($u['nombre'] ?? '') ?></td>
          <td><?= htmlspecialchars($u['apellido_paterno'] ?? '') ?></td>
          <td><?= htmlspecialchars($u['apellido_materno'] ?? '') ?></td>
          <td><?= htmlspecialchars($u['telefono'] ?? '') ?></td>
          <td><?= htmlspecialchars($u['correo'] ?? '') ?></td>
          <td><?= htmlspecialchars($u['rol'] ?? '') ?></td>
          <td>
            <button 
              class="btn btn-warning btn-sm btnEditar"
              data-id="<?= $u['id'] ?>"
              data-nombre="<?= htmlspecialchars($u['nombre']) ?>"
              data-apellido_paterno="<?= htmlspecialchars($u['apellido_paterno']) ?>"
              data-apellido_materno="<?= htmlspecialchars($u['apellido_materno']) ?>"
              data-telefono="<?= htmlspecialchars($u['telefono']) ?>"
              data-correo="<?= htmlspecialchars($u['correo']) ?>"
              data-rol="<?= htmlspecialchars($u['rol']) ?>"
              data-bs-toggle="modal"
              data-bs-target="#modalEditar"
            >Editar</button>

            <a href="index.php?controller=user&action=delete&id=<?= $u['id'] ?>" 
               class="btn btn-danger btn-sm"
               onclick="return confirm('¿Estás seguro de eliminar este usuario?');">
               Eliminar
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="8">No hay usuarios registrados.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<!-- Modal Agregar Usuario -->
<div class="modal fade" id="modalAgregar" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="index.php?controller=user&action=insert" class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Agregar Usuario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row g-2 mb-2">
          <div class="col"><input type="text" class="form-control" name="nombre" placeholder="Nombre" required></div>
          <div class="col"><input type="text" class="form-control" name="apellido_paterno" placeholder="Apellido paterno"></div>
          <div class="col"><input type="text" class="form-control" name="apellido_materno" placeholder="Apellido materno"></div>
        </div>
        <div class="row g-2 mb-2">
          <div class="col"><input type="text" class="form-control" name="telefono" placeholder="Teléfono"></div>
          <div class="col"><input type="email" class="form-control" name="correo" placeholder="Correo"></div>
        </div>
        <div class="row g-2">
          <div class="col"><input type="password" class="form-control" name="password" placeholder="Contraseña"></div>
          <div class="col">
            <select name="rol" class="form-select" required>
              <option value="">Seleccione rol...</option>
              <option value="Administrador">Administrador</option>
              <option value="CECAM">CECAM</option>
              <option value="Universitario">Universitario</option>
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button class="btn btn-success">Guardar</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Editar Usuario -->
<div class="modal fade" id="modalEditar" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="index.php?controller=user&action=update" class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title">Editar Usuario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" name="id" id="edit_id">

        <div class="row g-2 mb-2">
          <div class="col"><input type="text" class="form-control" name="nombre" id="edit_nombre" required></div>
          <div class="col"><input type="text" class="form-control" name="apellido_paterno" id="edit_apellido_paterno"></div>
          <div class="col"><input type="text" class="form-control" name="apellido_materno" id="edit_apellido_materno"></div>
        </div>

        <div class="row g-2 mb-2">
          <div class="col"><input type="text" class="form-control" name="telefono" id="edit_telefono"></div>
          <div class="col"><input type="email" class="form-control" name="correo" id="edit_correo"></div>
        </div>

        <div class="row g-2">
          <div class="col"><input type="password" class="form-control" name="password" placeholder="Nueva contraseña (opcional)"></div>
          <div class="col">
            <select name="rol" id="edit_rol" class="form-select">
              <option value="Administrador">Administrador</option>
              <option value="CECAM">CECAM</option>
              <option value="Universitario">Universitario</option>
            </select>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button class="btn btn-warning">Guardar</button>
      </div>
    </form>
  </div>
</div>

<footer>© 2025 CECAM | Sistema de Gestión Ambiental</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const editButtons = document.querySelectorAll('.btnEditar');
  editButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      document.getElementById('edit_id').value = btn.dataset.id;
      document.getElementById('edit_nombre').value = btn.dataset.nombre;
      document.getElementById('edit_apellido_paterno').value = btn.dataset.apellido_paterno;
      document.getElementById('edit_apellido_materno').value = btn.dataset.apellido_materno;
      document.getElementById('edit_telefono').value = btn.dataset.telefono;
      document.getElementById('edit_correo').value = btn.dataset.correo;
      document.getElementById('edit_rol').value = btn.dataset.rol;
    });
  });
});
</script>

</body>
</html>
