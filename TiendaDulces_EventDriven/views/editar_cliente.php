<?php // /views/editar_cliente.php ?>
<div class="container mt-4">
  <div class="card shadow-sm">
    <div class="card-body">
      <h2 class="h6 mb-3">Editar Cliente</h2>
      <form method="post" action="index.php?action=editar_cliente&id=<?= (int)$cliente['id'] ?>">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Nombres</label>
            <input name="nombres" class="form-control" value="<?= htmlspecialchars($cliente['nombres']) ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Apellidos</label>
            <input name="apellidos" class="form-control" value="<?= htmlspecialchars($cliente['apellidos']) ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($cliente['email'] ?? '') ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label">Teléfono</label>
            <input name="telefono" class="form-control" value="<?= htmlspecialchars($cliente['telefono'] ?? '') ?>">
          </div>
          <div class="col-md-12">
            <label class="form-label">Dirección</label>
            <input name="direccion" class="form-control" value="<?= htmlspecialchars($cliente['direccion'] ?? '') ?>">
          </div>
        </div>
        <div class="mt-3">
          <button class="btn btn-primary">Actualizar</button>
          <a href="index.php?action=lista_clientes" class="btn btn-outline-secondary">Cancelar</a>
        </div>
      </form>
    </div>
  </div>
</div>
