<?php
// /listeners/OnMarcaCreada.php
require_once __DIR__ . '/../lib/Flash.php';
class OnMarcaCreada {
  public function __invoke(array $payload) {
    $n = isset($payload['nombre']) ? htmlspecialchars($payload['nombre']) : '';
    Flash::push('success', "Marca creada: " . $n);
  }
}
