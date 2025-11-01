<?php // /views/agregar_categoria.php ?>
<div class="container mt-4">
  <div class="card shadow-sm">
    <div class="card-body">
      <h2 class="h6 mb-3">Nueva Categoría</h2>
      <form method="post" action="index.php?action=agregar_categoria">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Nombre</label>
            <input name="nombre" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Color (hex)</label>
            <input name="color" class="form-control" placeholder="#FF6B6B">
          </div>
          <div class="col-md-4">
            <label class="form-label">Icono (clase)</label>
            <input name="icono" class="form-control" placeholder="bi-heart">
          </div>
          <div class="col-12">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control" rows="2"></textarea>
          </div>
        </div>
        <div class="mt-3">
          <button class="btn btn-primary">Guardar</button>
          <a href="index.php?action=agregar_dulce" class="btn btn-outline-secondary">Volver</a>
        </div>
      </form>
    </div>
  </div>
</div>
