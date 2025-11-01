<?php
require_once __DIR__ . '/../lib/Flash.php';
class OnClienteEditado {
  public function __invoke(array $payload) {
    $id = (int)($payload['id'] ?? 0);
    $n  = htmlspecialchars(($payload['nombres'] ?? '') . ' ' . ($payload['apellidos'] ?? ''));
    Flash::push('success', "Cliente editado (#$id): $n");
  }
}
