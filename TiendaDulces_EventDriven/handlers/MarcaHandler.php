<?php
// /handlers/MarcaHandler.php
require_once __DIR__ . '/../events/bootstrap.php';

class MarcaHandler {
  public function __construct(private PDO $conn) {}

  public function crear(string $nombre): bool {
    $stmt = $this->conn->prepare("INSERT INTO marcas (nombre) VALUES (:n)");
    $ok = $stmt->execute([':n'=>$nombre]);
    if ($ok) dispatcher()->dispatch(EventNames::MARCA_CREADA, ['nombre'=>$nombre]);
    return $ok;
  }

  public function listar(): array {
    return $this->conn->query("SELECT * FROM marcas ORDER BY id DESC")->fetchAll();
  }

  public function obtener(int $id): ?array {
    $stmt = $this->conn->prepare("SELECT * FROM marcas WHERE id=:id LIMIT 1");
    $stmt->execute([':id'=>$id]);
    $row = $stmt->fetch();
    return $row ?: null;
  }

  public function editar(int $id, string $nombre): bool {
    $stmt = $this->conn->prepare("UPDATE marcas SET nombre=:n WHERE id=:id");
    $ok = $stmt->execute([':n'=>$nombre, ':id'=>$id]);
    if ($ok) dispatcher()->dispatch(EventNames::MARCA_EDITADA, ['id'=>$id,'nombre'=>$nombre]);
    return $ok;
  }

  public function eliminar(int $id): bool {
    $stmt = $this->conn->prepare("DELETE FROM marcas WHERE id=:id");
    return $stmt->execute([':id'=>$id]);
  }
}
