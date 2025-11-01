<?php
// /listeners/OnUserLoggedOut.php
require_once __DIR__ . '/../lib/Flash.php';
class OnUserLoggedOut {
  public function __invoke(array $payload) {
    unset($_SESSION['menu_enabled']);
    Flash::push('info', 'Sesión cerrada correctamente.');
  }
}
