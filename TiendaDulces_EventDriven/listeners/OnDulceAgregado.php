<?php
// /listeners/OnDulceAgregado.php
require_once __DIR__ . '/../lib/Flash.php';
class OnDulceAgregado {
  public function __invoke(array $payload) {
    $n = isset($payload['nombre']) ? htmlspecialchars($payload['nombre']) : '(sin nombre)';
    Flash::push('success', "Dulce agregado: " . $n);
    $_SESSION['cache_list_dulces_invalid'] = true; // cache sencillo
  }
}
