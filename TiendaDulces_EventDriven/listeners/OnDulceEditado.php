<?php
// /listeners/OnDulceEditado.php
require_once __DIR__ . '/../lib/Flash.php';
class OnDulceEditado {
  public function __invoke(array $payload) {
    $id = (int)($payload['id'] ?? 0);
    $n  = isset($payload['nombre']) ? htmlspecialchars($payload['nombre']) : '';
    Flash::push('success', "Dulce editado (#{$id}): " . $n);
    $_SESSION['cache_list_dulces_invalid'] = true;
  }
}
