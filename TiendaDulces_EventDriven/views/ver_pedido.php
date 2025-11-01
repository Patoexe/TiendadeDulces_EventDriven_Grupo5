<?php // /views/ver_pedido.php ?>
<div class="container mt-4">
  <h2 class="h6 mb-3">Pedido #<?= (int)$pedido_id ?></h2>
  <ul class="list-group">
    <?php foreach ($items as $it): ?>
    <li class="list-group-item d-flex justify-content-between align-items-center">
      <div>
        <?= htmlspecialchars($it['nombre']) ?> (x<?= (int)$it['cantidad'] ?>)
      </div>
      <div>$<?= number_format($it['precio']*$it['cantidad'],2) ?></div>
    </li>
    <?php endforeach; ?>
    <?php if (empty($items)): ?>
    <li class="list-group-item text-center text-muted">Sin items</li>
    <?php endif; ?>
  </ul>
  <a class="btn btn-outline-secondary mt-3" href="index.php?action=mis_pedidos">Volver</a>
</div>
