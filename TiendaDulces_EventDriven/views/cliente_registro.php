<?php // /views/cliente_registro.php ?>
<div class="container mt-4">
  <div class="row justify-content-center">
    <div class="col-md-7">
      <div class="card shadow-sm">
        <div class="card-body">
          <h2 class="h6 mb-3">Registro de Cliente</h2>
          <form method="post" action="index.php?action=cliente_registro">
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
                <input type="email" name="email" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Teléfono</label>
                <input name="telefono" class="form-control">
              </div>
              <div class="col-md-6">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" required>
              </div>
            </div>
            <div class="mt-3">
              <button class="btn btn-primary">Crear cuenta</button>
              <a href="index.php?action=cliente_login" class="btn btn-outline-secondary">Ya tengo cuenta</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
