<?php // /views/cliente_login.php ?>
<div class="container mt-4">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow-sm">
        <div class="card-body">
          <h2 class="h6 mb-3">Iniciar sesión (Cliente)</h2>
          <form method="post" action="index.php?action=cliente_login">
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Contraseña</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-primary w-100">Entrar</button>
          </form>
          <div class="mt-3 text-muted small">
            ¿No tienes cuenta? <a href="index.php?action=cliente_registro">Regístrate</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
