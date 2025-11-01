<?php
// /handlers/CategoriaHandler.php
require_once __DIR__ . '/../events/bootstrap.php';

class CategoriaHandler {
  public function __construct(private PDO $conn) {}

  public function crear(string $nombre, ?string $descripcion=null, ?string $color=null, ?string $icono=null): bool {
    $stmt = $this->conn->prepare(
      "INSERT INTO categorias (nombre, descripcion, color, icono) VALUES (:n,:d,:c,:i)"
    );
    $ok = $stmt->execute([':n'=>$nombre, ':d'=>$descripcion, ':c'=>$color, ':i'=>$icono]);
    if ($ok) dispatcher()->dispatch(EventNames::CATEGORIA_CREADA, ['nombre'=>$nombre]);
    return $ok;
  }

  public function listar(): array {
    return $this->conn->query("SELECT * FROM categorias ORDER BY id DESC")->fetchAll();
  }

  public function obtener(int $id): ?array {
    $stmt = $this->conn->prepare("SELECT * FROM categorias WHERE id=:id LIMIT 1");
    $stmt->execute([':id'=>$id]);
    $row = $stmt->fetch();
    return $row ?: null;
  }

  public function editar(int $id, string $nombre, ?string $descripcion=null, ?string $color=null, ?string $icono=null): bool {
    $stmt = $this->conn->prepare(
      "UPDATE categorias SET nombre=:n, descripcion=:d, color=:c, icono=:i WHERE id=:id"
    );
    $ok = $stmt->execute([':n'=>$nombre, ':d'=>$descripcion, ':c'=>$color, ':i'=>$icono, ':id'=>$id]);
    if ($ok) dispatcher()->dispatch(EventNames::CATEGORIA_EDITADA, ['id'=>$id,'nombre'=>$nombre]);
    return $ok;
  }

  public function eliminar(int $id): bool {
    $stmt = $this->conn->prepare("DELETE FROM categorias WHERE id=:id");
    return $stmt->execute([':id'=>$id]);
  }
}
