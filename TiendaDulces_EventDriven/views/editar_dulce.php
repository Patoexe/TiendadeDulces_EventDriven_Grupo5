<?php // /views/editar_dulce.php ?>
<?php if (!$dulce): ?>
<div class="container mt-4">
  <div class="alert alert-danger">Producto no encontrado.</div>
</div>
<?php else: ?>
<div class="container mt-4">
  <div class="card shadow-sm">
    <div class="card-body">
      <h2 class="h6 mb-3">Editar Producto</h2>
      <form method="post" action="index.php?action=editar_dulce&id=<?= (int)$dulce['id'] ?>">
        <div class="mb-3">
          <label class="form-label">Nombre</label>
          <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($dulce['nombre'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Precio</label>
          <input type="number" step="0.01" name="precio" class="form-control" value="<?= htmlspecialchars($dulce['precio'] ?? '0') ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Categoría</label>
          <select name="categoria_id" class="form-select">
            <?php foreach ($cats as $c): ?>
              <option value="<?= (int)$c['id'] ?>" <?= ((int)($dulce['categoria_id'] ?? 0)===(int)$c['id'])?'selected':'' ?>>
                <?= htmlspecialchars($c['nombre']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Marca</label>
          <select name="marca_id" class="form-select">
            <?php foreach ($marcas as $m): ?>
              <option value="<?= (int)$m['id'] ?>" <?= ((int)($dulce['marca_id'] ?? 0)===(int)$m['id'])?'selected':'' ?>>
                <?= htmlspecialchars($m['nombre']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">URL de imagen</label>
          <input type="url" name="imagen_url" class="form-control" value="<?= htmlspecialchars($dulce['imagen_url'] ?? '') ?>">
        </div>
        <button class="btn btn-primary">Actualizar</button>
        <a href="index.php?action=lista_dulces" class="btn btn-outline-secondary">Cancelar</a>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>
