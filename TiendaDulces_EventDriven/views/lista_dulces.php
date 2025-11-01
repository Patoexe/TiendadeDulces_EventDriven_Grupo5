<?php // /views/lista_dulces.php (cards for clientes, table for admin) ?>
<div class="container mt-3">
  <div class="d-flex justify-content-between align-items-center mb-2">
    <h2 class="h5 m-0">Productos</h2>
    <?php if (!empty($_SESSION['menu_enabled'])): ?>
      <a href="index.php?action=agregar_dulce" class="btn btn-sm btn-light">Agregar</a>
    <?php endif; ?>
  </div>

  <?php if (!empty($_SESSION['menu_enabled'])): ?>
    <!-- Admin view: table -->
    <div class="table-responsive bg-white rounded">
      <table class="table table-sm align-middle m-0">
        <thead class="table-light">
          <tr>
            <th>#</th><th>Nombre</th><th>Precio</th><th>Categoría</th><th>Marca</th><th>Imagen</th><th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($dulces as $d): ?>
          <tr>
            <td><?= (int)$d['id'] ?></td>
            <td><?= htmlspecialchars($d['nombre']) ?></td>
            <td><span class="badge-bubble">$<?= number_format($d['precio'],2) ?></span></td>
            <td><?= htmlspecialchars($d['categoria'] ?? '-') ?></td>
            <td><?= htmlspecialchars($d['marca'] ?? '-') ?></td>
            <td>
              <?php if (!empty($d['imagen_url'])): ?>
                <img src="<?= htmlspecialchars($d['imagen_url']) ?>" alt="" style="height:38px">
              <?php else: ?>—<?php endif; ?>
            </td>
            <td class="d-flex gap-2">
              <a class="btn btn-sm btn-outline-primary" href="index.php?action=editar_dulce&id=<?= (int)$d['id'] ?>">Editar</a>
              <form method="post" action="index.php?action=eliminar_dulce" onsubmit="return confirm('¿Eliminar este producto?');">
                <input type="hidden" name="id" value="<?= (int)$d['id'] ?>">
                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($dulces)): ?>
          <tr><td colspan="7" class="text-center text-muted">Sin registros</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <!-- Cliente/visitante: grid cards -->
    <div class="row g-3">
      <?php foreach ($dulces as $d): ?>
      <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <div class="product-card">
          <div class="thumb">
            <?php if (!empty($d['imagen_url'])): ?>
              <img src="<?= htmlspecialchars($d['imagen_url']) ?>" alt="<?= htmlspecialchars($d['nombre']) ?>">
            <?php else: ?>
              <img src="https://cdn.jsdelivr.net/gh/tabler/tabler-icons/icons/candy.svg" alt="" style="height:96px; opacity:.6">
            <?php endif; ?>
          </div>
          <div class="body">
            <div class="title"><?= htmlspecialchars($d['nombre']) ?></div>
            <div class="d-flex justify-content-between align-items-center">
              <div class="meta"><?= htmlspecialchars($d['marca'] ?? '-') ?> · <?= htmlspecialchars($d['categoria'] ?? '-') ?></div>
              <div class="price">$<?= number_format($d['precio'],2) ?></div>
            </div>
          </div>
          <div class="actions">
            <a class="btn-bubble w-100 text-center" href="index.php?action=agregar_carrito&id=<?= (int)$d['id'] ?>">Añadir al carrito</a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (empty($dulces)): ?>
        <div class="col-12"><div class="alert alert-info">No hay productos disponibles.</div></div>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>
