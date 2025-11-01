<?php
// /listeners/OnUserLoggedIn.php
require_once __DIR__ . '/../lib/Flash.php';

class OnUserLoggedIn {
  public function __invoke(array $payload) {
    $_SESSION['menu_enabled'] = true; // habilita menú dinámico
    Flash::push('success', '¡Inicio de sesión correcto! Menú habilitado.');
  }
}
