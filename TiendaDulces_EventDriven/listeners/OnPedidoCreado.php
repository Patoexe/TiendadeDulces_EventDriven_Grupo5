<?php
require_once __DIR__ . '/../lib/Flash.php';
class OnPedidoCreado {
  public function __invoke(array $payload) {
    $id = (int)($payload['pedido_id'] ?? 0);
    $total = number_format((float)($payload['total'] ?? 0), 2);
    Flash::push('success', "Pedido #$id creado correctamente. Total: $$total");
  }
}
