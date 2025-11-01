<?php // /views/checkout.php ?>
<div class="container mt-4">
  <div class="row">
    <div class="col-md-7">
      <div class="card shadow-sm">
        <div class="card-body">
          <h2 class="h6 mb-3">Confirmar pedido</h2>
          <p class="text-muted">Cliente: <strong><?= htmlspecialchars(ClienteAuth::cliente()['nombres']) ?></strong></p>
          <ul class="list-group mb-3">
            <?php $total=0; foreach ($items as $it): $sub=$it['precio']*$it['cantidad']; $total+=$sub; ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <span><?= htmlspecialchars($it['nombre']) ?> (x<?= (int)$it['cantidad'] ?>)</span>
              <span>$<?= number_format($sub,2) ?></span>
            </li>
            <?php endforeach; ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <strong>Total</strong><strong>$<?= number_format($total,2) ?></strong>
            </li>
          </ul>
          <form method="post" action="index.php?action=confirmar_pedido">
            <button class="btn btn-success">Confirmar pedido</button>
            <a href="index.php?action=carrito" class="btn btn-outline-secondary">Volver</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
