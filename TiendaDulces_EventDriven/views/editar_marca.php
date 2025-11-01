<?php // /views/editar_marca.php ?>
<div class="container mt-4">
  <div class="card shadow-sm">
    <div class="card-body">
      <h2 class="h6 mb-3">Editar Marca</h2>
      <form method="post" action="index.php?action=editar_marca&id=<?= (int)$marca['id'] ?>">
        <div class="mb-3">
          <label class="form-label">Nombre</label>
          <input name="nombre" class="form-control" value="<?= htmlspecialchars($marca['nombre']) ?>" required>
        </div>
        <button class="btn btn-primary">Actualizar</button>
        <a href="index.php?action=marcas" class="btn btn-outline-secondary">Cancelar</a>
      </form>
    </div>
  </div>
</div>
