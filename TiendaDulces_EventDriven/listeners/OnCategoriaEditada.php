<?php
require_once __DIR__ . '/../lib/Flash.php';
class OnCategoriaEditada {
  public function __invoke(array $payload) {
    $n = htmlspecialchars($payload['nombre'] ?? '');
    Flash::push('success', "Categoría editada: $n");
  }
}
