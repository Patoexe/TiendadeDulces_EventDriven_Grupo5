<?php
// /listeners/OnCategoriaCreada.php
require_once __DIR__ . '/../lib/Flash.php';
class OnCategoriaCreada {
  public function __invoke(array $payload) {
    $n = isset($payload['nombre']) ? htmlspecialchars($payload['nombre']) : '';
    Flash::push('success', "Categoría creada: " . $n);
  }
}
