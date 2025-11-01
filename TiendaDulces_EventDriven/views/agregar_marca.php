<?php // /views/agregar_marca.php ?>
<div class="container mt-4">
  <div class="card shadow-sm">
    <div class="card-body">
      <h2 class="h6 mb-3">Nueva Marca</h2>
      <form method="post" action="index.php?action=agregar_marca">
        <div class="mb-3">
          <label class="form-label">Nombre</label>
          <input name="nombre" class="form-control" required>
        </div>
        <button class="btn btn-primary">Guardar</button>
        <a href="index.php?action=agregar_dulce" class="btn btn-outline-secondary">Volver</a>
      </form>
    </div>
  </div>
</div>
