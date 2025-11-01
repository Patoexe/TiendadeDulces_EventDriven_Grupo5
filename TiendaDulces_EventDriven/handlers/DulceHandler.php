<?php
// /handlers/DulceHandler.php
require_once __DIR__ . '/../events/bootstrap.php';

class DulceHandler {
  public function __construct(private PDO $conn) {}

  public function agregar(string $nombre, float $precio, ?int $categoria_id, ?int $marca_id, ?string $imagen_url=null): bool {
    $stmt = $this->conn->prepare(
      "INSERT INTO dulces (nombre, precio, categoria_id, marca_id, imagen_url)
       VALUES (:n,:p,:c,:m,:u)"
    );
    $ok = $stmt->execute([
      ':n'=>$nombre, ':p'=>$precio, ':c'=>$categoria_id ?: null, ':m'=>$marca_id ?: null, ':u'=>$imagen_url
    ]);
    if ($ok) dispatcher()->dispatch(EventNames::DULCE_AGREGADO, ['nombre'=>$nombre]);
    return $ok;
  }

  public function listar(): array {
    $sql = "SELECT d.id, d.nombre, d.precio, d.categoria_id, d.marca_id, d.imagen_url,
                   c.nombre AS categoria, m.nombre AS marca
            FROM dulces d
            LEFT JOIN categorias c ON c.id = d.categoria_id
            LEFT JOIN marcas m ON m.id = d.marca_id
            ORDER BY d.id DESC";
    $stmt = $this->conn->query($sql);
    return $stmt->fetchAll();
  }

  public function obtener(int $id): ?array {
    $stmt = $this->conn->prepare("SELECT * FROM dulces WHERE id=:id LIMIT 1");
    $stmt->execute([':id'=>$id]);
    $row = $stmt->fetch();
    return $row ?: null;
  }

  public function editar(int $id, string $nombre, float $precio, ?int $categoria_id, ?int $marca_id, ?string $imagen_url=null): bool {
    $stmt = $this->conn->prepare(
      "UPDATE dulces
         SET nombre=:n, precio=:p, categoria_id=:c, marca_id=:m, imagen_url=:u
       WHERE id=:id
       LIMIT 1"
    );
    $ok = $stmt->execute([
      ':n'=>$nombre, ':p'=>$precio, ':c'=>$categoria_id ?: null, ':m'=>$marca_id ?: null, ':u'=>$imagen_url, ':id'=>$id
    ]);
    if ($ok) dispatcher()->dispatch(EventNames::DULCE_EDITADO, ['id'=>$id,'nombre'=>$nombre]);
    return $ok;
  }

  public function eliminar(int $id): bool {
    $stmt = $this->conn->prepare("DELETE FROM dulces WHERE id=:id LIMIT 1");
    $stmt->execute([':id'=>$id]);
    return $stmt->rowCount() > 0;
  }
}
