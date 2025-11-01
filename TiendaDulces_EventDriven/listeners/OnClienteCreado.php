<?php
require_once __DIR__ . '/../lib/Flash.php';
class OnClienteCreado {
  public function __invoke(array $payload) {
    $n = htmlspecialchars(($payload['nombres'] ?? '') . ' ' . ($payload['apellidos'] ?? ''));
    Flash::push('success', "Cliente creado: $n");
  }
}
