<?php // /views/agregar_cliente.php ?>
<div class="container mt-4">
  <div class="card shadow-sm">
    <div class="card-body">
      <h2 class="h6 mb-3">Nuevo Cliente</h2>
      <form method="post" action="index.php?action=agregar_cliente">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Nombres</label>
            <input name="nombres" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Apellidos</label>
            <input name="apellidos" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control">
          </div>
          <div class="col-md-3">
            <label class="form-label">Teléfono</label>
            <input name="telefono" class="form-control">
          </div>
          <div class="col-md-12">
            <label class="form-label">Dirección</label>
            <input name="direccion" class="form-control">
          </div>
        </div>
        <div class="mt-3">
          <button class="btn btn-primary">Guardar</button>
          <a href="index.php?action=lista_clientes" class="btn btn-outline-secondary">Cancelar</a>
        </div>
      </form>
    </div>
  </div>
</div>
