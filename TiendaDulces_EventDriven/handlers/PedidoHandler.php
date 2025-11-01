<?php
require_once __DIR__ . '/../events/bootstrap.php';
require_once __DIR__ . '/DulceHandler.php';

class PedidoHandler {
  public function __construct(private PDO $conn) {}

  public function crearPedido(int $cliente_id, array $items): ?int {
    if (empty($items)) return null;
    $this->conn->beginTransaction();
    try {
      $stmt = $this->conn->prepare("INSERT INTO pedidos (cliente_id, total) VALUES (:c, 0)");
      $stmt->execute([':c'=>$cliente_id]);
      $pedido_id = (int)$this->conn->lastInsertId();

      $total = 0;
      $stmtItem = $this->conn->prepare("INSERT INTO pedido_items (pedido_id, dulce_id, nombre, precio, cantidad) VALUES (:p,:d,:n,:pr,:q)");
      foreach ($items as $it) {
        $subtotal = (float)$it['precio'] * (int)$it['cantidad'];
        $total += $subtotal;
        $stmtItem->execute([
          ':p'=>$pedido_id, ':d'=>$it['id'], ':n'=>$it['nombre'], ':pr'=>$it['precio'], ':q'=>$it['cantidad']
        ]);
      }
      $stmtUp = $this->conn->prepare("UPDATE pedidos SET total=:t WHERE id=:id");
      $stmtUp->execute([':t'=>$total, ':id'=>$pedido_id]);

      $this->conn->commit();
      dispatcher()->dispatch(EventNames::PEDIDO_CREADO, ['pedido_id'=>$pedido_id,'cliente_id'=>$cliente_id,'total'=>$total]);
      return $pedido_id;
    } catch (Throwable $e) {
      $this->conn->rollBack();
      return null;
    }
  }

  public function listarPorCliente(int $cliente_id): array {
    $stmt = $this->conn->prepare("SELECT * FROM pedidos WHERE cliente_id=:c ORDER BY id DESC");
    $stmt->execute([':c'=>$cliente_id]);
    return $stmt->fetchAll();
  }

  public function itemsDePedido(int $pedido_id): array {
    $stmt = $this->conn->prepare("SELECT * FROM pedido_items WHERE pedido_id=:p");
    $stmt->execute([':p'=>$pedido_id]);
    return $stmt->fetchAll();
  }
}
