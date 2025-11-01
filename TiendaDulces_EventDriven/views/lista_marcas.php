<?php // /views/lista_marcas.php ?>
<div class="container mt-3">
  <div class="d-flex justify-content-between align-items-center mb-2">
    <h2 class="h5 m-0">Marcas</h2>
    <a href="index.php?action=agregar_marca" class="btn btn-sm btn-success">Agregar</a>
  </div>
  <div class="table-responsive bg-white shadow-sm rounded">
    <table class="table table-sm table-striped align-middle m-0">
      <thead class="table-light">
        <tr>
          <th>#</th><th>Nombre</th><th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($marcas as $m): ?>
          <tr>
            <td><?= (int)$m['id'] ?></td>
            <td><?= htmlspecialchars($m['nombre']) ?></td>
            <td class="d-flex gap-2">
              <a class="btn btn-sm btn-outline-primary" href="index.php?action=editar_marca&id=<?= (int)$m['id'] ?>">Editar</a>
              <form method="post" action="index.php?action=eliminar_marca&id=<?= (int)$m['id'] ?>" onsubmit="return confirm('¿Eliminar esta marca?');">
                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($marcas)): ?>
          <tr><td colspan="3" class="text-center text-muted">Sin registros</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
