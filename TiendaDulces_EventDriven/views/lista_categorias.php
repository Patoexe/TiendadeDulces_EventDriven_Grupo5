<?php // /views/lista_categorias.php ?>
<div class="container mt-3">
  <div class="d-flex justify-content-between align-items-center mb-2">
    <h2 class="h5 m-0">Categorías</h2>
    <a href="index.php?action=agregar_categoria" class="btn btn-sm btn-success">Agregar</a>
  </div>
  <div class="table-responsive bg-white shadow-sm rounded">
    <table class="table table-sm table-striped align-middle m-0">
      <thead class="table-light">
        <tr>
          <th>#</th><th>Nombre</th><th>Color</th><th>Icono</th><th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($categorias as $c): ?>
          <tr>
            <td><?= (int)$c['id'] ?></td>
            <td><?= htmlspecialchars($c['nombre']) ?></td>
            <td><?= htmlspecialchars($c['color'] ?? '') ?></td>
            <td><?= htmlspecialchars($c['icono'] ?? '') ?></td>
            <td class="d-flex gap-2">
              <a class="btn btn-sm btn-outline-primary" href="index.php?action=editar_categoria&id=<?= (int)$c['id'] ?>">Editar</a>
              <form method="post" action="index.php?action=eliminar_categoria&id=<?= (int)$c['id'] ?>" onsubmit="return confirm('¿Eliminar esta categoría?');">
                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($categorias)): ?>
          <tr><td colspan="5" class="text-center text-muted">Sin registros</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
