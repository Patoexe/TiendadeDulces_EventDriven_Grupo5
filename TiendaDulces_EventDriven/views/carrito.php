<?php // /views/carrito.php ?>
<div class="container mt-4">
  <h2 class="h5 mb-3">Mi carrito</h2>
  <div class="table-responsive bg-white shadow-sm rounded">
    <table class="table table-sm table-striped align-middle m-0">
      <thead class="table-light">
        <tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th></th></tr>
      </thead>
      <tbody>
        <?php $total = 0; foreach ($items as $it): $sub = $it['precio']*$it['cantidad']; $total+=$sub; ?>
        <tr>
          <td>
            <?php if(!empty($it['imagen_url'])): ?><img src="<?= htmlspecialchars($it['imagen_url']) ?>" style="height:32px" class="me-2"><?php endif; ?>
            <?= htmlspecialchars($it['nombre']) ?>
          </td>
          <td>$<?= number_format($it['precio'],2) ?></td>
          <td><?= (int)$it['cantidad'] ?></td>
          <td>$<?= number_format($sub,2) ?></td>
          <td><a class="btn btn-sm btn-outline-danger" href="index.php?action=quitar_carrito&id=<?= (int)$it['id'] ?>">Quitar</a></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($items)): ?>
        <tr><td colspan="5" class="text-center text-muted">Carrito vacío</td></tr>
        <?php endif; ?>
      </tbody>
      <?php if (!empty($items)): ?>
      <tfoot>
        <tr><th colspan="3" class="text-end">Total</th><th>$<?= number_format($total,2) ?></th><th></th></tr>
      </tfoot>
      <?php endif; ?>
    </table>
  </div>

  <div class="mt-3">
    <a class="btn btn-outline-secondary" href="index.php?action=lista_dulces">Seguir comprando</a>
    <?php if (!empty($items)): ?>
      <?php if (!ClienteAuth::check()): ?>
        <a class="btn btn-primary" href="index.php?action=cliente_login">Inicia sesión para comprar</a>
      <?php else: ?>
        <a class="btn btn-success" href="index.php?action=checkout">Proceder al pago</a>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</div>
