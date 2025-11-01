<?php // /views/editar_categoria.php ?>
<div class="container mt-4">
  <div class="card shadow-sm">
    <div class="card-body">
      <h2 class="h6 mb-3">Editar Categoría</h2>
      <form method="post" action="index.php?action=editar_categoria&id=<?= (int)$categoria['id'] ?>">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Nombre</label>
            <input name="nombre" class="form-control" value="<?= htmlspecialchars($categoria['nombre']) ?>" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Color (hex)</label>
            <input name="color" class="form-control" value="<?= htmlspecialchars($categoria['color'] ?? '') ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label">Icono (clase)</label>
            <input name="icono" class="form-control" value="<?= htmlspecialchars($categoria['icono'] ?? '') ?>">
          </div>
          <div class="col-12">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control" rows="2"><?= htmlspecialchars($categoria['descripcion'] ?? '') ?></textarea>
          </div>
        </div>
        <div class="mt-3">
          <button class="btn btn-primary">Actualizar</button>
          <a href="index.php?action=categorias" class="btn btn-outline-secondary">Cancelar</a>
        </div>
      </form>
    </div>
  </div>
</div>
