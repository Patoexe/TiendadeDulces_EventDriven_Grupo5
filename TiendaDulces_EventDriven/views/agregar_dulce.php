<?php // /views/agregar_dulce.php ?>
<div class="container mt-4">
  <div class="row">
    <div class="col-md-7">
      <div class="card shadow-sm">
        <div class="card-body">
          <h2 class="h6 mb-3">Agregar producto</h2>
          <form method="post" action="index.php?action=agregar_dulce">
            <div class="mb-3">
              <label class="form-label">Nombre</label>
              <input type="text" name="nombre" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Precio</label>
              <input type="number" step="0.01" name="precio" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Categoría</label>
              <select name="categoria_id" class="form-select" required>
                <?php foreach ($cats as $c): ?>
                  <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Marca</label>
              <select name="marca_id" class="form-select" required>
                <?php foreach ($marcas as $m): ?>
                  <option value="<?= (int)$m['id'] ?>"><?= htmlspecialchars($m['nombre']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">URL de imagen</label>
              <input type="url" name="imagen_url" class="form-control" placeholder="https://...">
            </div>
            <button class="btn btn-primary">Guardar</button>
            <a href="index.php?action=lista_dulces" class="btn btn-outline-secondary">Cancelar</a>
          </form>
        </div>
      </div>
    </div>

    <div class="col-md-5">
      <div class="card shadow-sm mb-3">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <h2 class="h6 m-0">Categorías</h2>
            <a class="btn btn-sm btn-outline-primary" href="index.php?action=agregar_categoria">Nueva</a>
          </div>
          <p class="text-muted small m-0">Administra catálogos sin salir del flujo.</p>
        </div>
      </div>

      <div class="card shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <h2 class="h6 m-0">Marcas</h2>
            <a class="btn btn-sm btn-outline-primary" href="index.php?action=agregar_marca">Nueva</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
