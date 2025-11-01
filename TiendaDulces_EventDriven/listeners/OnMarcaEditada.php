<?php
require_once __DIR__ . '/../lib/Flash.php';
class OnMarcaEditada {
  public function __invoke(array $payload) {
    $n = htmlspecialchars($payload['nombre'] ?? '');
    Flash::push('success', "Marca editada: $n");
  }
}
