<?php // /views/lista_clientes.php ?>
<div class="container mt-3">
  <div class="d-flex justify-content-between align-items-center mb-2">
    <h2 class="h5 m-0">Clientes</h2>
    <a href="index.php?action=agregar_cliente" class="btn btn-sm btn-success">Agregar</a>
  </div>
  <div class="table-responsive bg-white shadow-sm rounded">
    <table class="table table-sm table-striped align-middle m-0">
      <thead class="table-light">
        <tr>
          <th>#</th><th>Nombres</th><th>Apellidos</th><th>Email</th><th>Teléfono</th><th>Dirección</th><th>Acciones</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($clientes as $c): ?>
        <tr>
          <td><?= (int)$c['id'] ?></td>
          <td><?= htmlspecialchars($c['nombres']) ?></td>
          <td><?= htmlspecialchars($c['apellidos']) ?></td>
          <td><?= htmlspecialchars($c['email'] ?? '') ?></td>
          <td><?= htmlspecialchars($c['telefono'] ?? '') ?></td>
          <td><?= htmlspecialchars($c['direccion'] ?? '') ?></td>
          <td class="d-flex gap-2">
            <a class="btn btn-sm btn-outline-primary" href="index.php?action=editar_cliente&id=<?= (int)$c['id'] ?>">Editar</a>
            <form method="post" action="index.php?action=eliminar_cliente&id=<?= (int)$c['id'] ?>" onsubmit="return confirm('¿Eliminar este cliente?');">
              <button class="btn btn-sm btn-outline-danger">Eliminar</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($clientes)): ?>
        <tr><td colspan="7" class="text-center text-muted">Sin registros</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
