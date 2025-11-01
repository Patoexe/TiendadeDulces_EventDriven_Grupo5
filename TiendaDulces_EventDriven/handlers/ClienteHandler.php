<?php
require_once __DIR__ . '/../events/bootstrap.php';

class ClienteHandler {
  public function __construct(private PDO $conn) {}

  public function listar(): array {
    return $this->conn->query("SELECT * FROM clientes ORDER BY id DESC")->fetchAll();
  }

  public function crear(string $nombres, string $apellidos, ?string $email, ?string $telefono, ?string $direccion): bool {
    $stmt = $this->conn->prepare(
      "INSERT INTO clientes (nombres, apellidos, email, telefono, direccion)
       VALUES (:n, :a, :e, :t, :d)"
    );
    $ok = $stmt->execute([':n'=>$nombres, ':a'=>$apellidos, ':e'=>$email, ':t'=>$telefono, ':d'=>$direccion]);
    if ($ok) dispatcher()->dispatch(EventNames::CLIENTE_CREADO, compact('nombres','apellidos','email'));
    return $ok;
  }

  public function obtener(int $id): ?array {
    $stmt = $this->conn->prepare("SELECT * FROM clientes WHERE id=:id LIMIT 1");
    $stmt->execute([':id'=>$id]);
    $row = $stmt->fetch();
    return $row ?: null;
  }

  public function editar(int $id, string $nombres, string $apellidos, ?string $email, ?string $telefono, ?string $direccion): bool {
    $stmt = $this->conn->prepare(
      "UPDATE clientes SET nombres=:n, apellidos=:a, email=:e, telefono=:t, direccion=:d WHERE id=:id"
    );
    $ok = $stmt->execute([':n'=>$nombres, ':a'=>$apellidos, ':e'=>$email, ':t'=>$telefono, ':d'=>$direccion, ':id'=>$id]);
    if ($ok) dispatcher()->dispatch(EventNames::CLIENTE_EDITADO, ['id'=>$id,'nombres'=>$nombres,'apellidos'=>$apellidos]);
    return $ok;
  }

  public function eliminar(int $id): bool {
    $stmt = $this->conn->prepare("DELETE FROM clientes WHERE id=:id");
    return $stmt->execute([':id'=>$id]);
  }
}
