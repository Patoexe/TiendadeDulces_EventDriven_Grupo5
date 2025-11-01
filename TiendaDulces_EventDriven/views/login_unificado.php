<?php // /views/login_unificado.php ?>
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow-sm">
        <div class="card-body">
          <h1 class="h5 text-center mb-3">Iniciar sesión</h1>
          <form method="post" action="index.php?action=login_unificado" autocomplete="off">
            <div class="mb-3">
              <label class="form-label">Rol</label>
              <select name="tipo" class="form-select" required>
                <option value="cliente">Cliente</option>
                <option value="admin">Administrador</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" placeholder="correo@ejemplo.com" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Contraseña</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-primary w-100">Entrar</button>
          </form>
          <div class="mt-3 text-center text-muted small">
            ¿Aún no tienes cuenta como cliente? <a href="index.php?action=cliente_registro">Regístrate</a>
          </div>
          <div class="mt-3 text-muted small">
            <strong>Admin demo:</strong> admin@example.com / 123456
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
