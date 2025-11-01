<?php
require_once __DIR__ . '/../lib/ClienteAuth.php';
require_once __DIR__ . '/../events/bootstrap.php';

class ClienteUserHandler {
  public function __construct(private PDO $conn) {}

  public function registrar(string $nombres, string $apellidos, string $email, string $password, ?string $telefono=null): bool {
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $this->conn->prepare("INSERT INTO clientes (nombres, apellidos, email, telefono) VALUES (:n,:a,:e,:t)");
    $ok = $stmt->execute([':n'=>$nombres, ':a'=>$apellidos, ':e'=>$email, ':t'=>$telefono]);
    if ($ok) {
      // Crear credenciales
      $stmt2 = $this->conn->prepare("INSERT INTO clientes_cred (cliente_id, email, password_hash) VALUES (LAST_INSERT_ID(), :e, :h)");
      $stmt2->execute([':e'=>$email, ':h'=>$hash]);
      dispatcher()->dispatch(EventNames::CLIENTE_CREADO, compact('nombres','apellidos','email'));
      return true;
    }
    return false;
  }

  public function login(string $email, string $password): bool {
    $stmt = $this->conn->prepare("SELECT c.*, cc.password_hash FROM clientes c JOIN clientes_cred cc ON cc.cliente_id = c.id WHERE cc.email = :e LIMIT 1");
    $stmt->execute([':e'=>$email]);
    $row = $stmt->fetch();
    if ($row && password_verify($password, $row['password_hash'])) {
      ClienteAuth::login($row);
      return true;
    }
    return false;
  }

  public function logout(): void { ClienteAuth::logout(); }
}
