<?php // /views/mis_pedidos.php ?>
<div class="container mt-4">
  <h2 class="h5 mb-3">Mis pedidos</h2>
  <div class="table-responsive bg-white shadow-sm rounded">
    <table class="table table-sm table-striped align-middle m-0">
      <thead class="table-light">
        <tr><th>#</th><th>Fecha</th><th>Total</th><th></th></tr>
      </thead>
      <tbody>
        <?php foreach ($pedidos as $p): ?>
        <tr>
          <td><?= (int)$p['id'] ?></td>
          <td><?= htmlspecialchars($p['created_at']) ?></td>
          <td>$<?= number_format($p['total'],2) ?></td>
          <td><a href="index.php?action=ver_pedido&id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-primary">Ver</a></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($pedidos)): ?>
        <tr><td colspan="4" class="text-center text-muted">Sin pedidos</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
