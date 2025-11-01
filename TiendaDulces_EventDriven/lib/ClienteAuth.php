<?php
class ClienteAuth {
  public static function login($cliente) { $_SESSION['cliente'] = ['id'=>$cliente['id'], 'nombres'=>$cliente['nombres'], 'email'=>$cliente['email'] ?? null]; }
  public static function logout() { unset($_SESSION['cliente']); }
  public static function cliente() { return $_SESSION['cliente'] ?? null; }
  public static function check() { return isset($_SESSION['cliente']); }
}
