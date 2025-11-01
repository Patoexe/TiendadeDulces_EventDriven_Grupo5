<?php
// /lib/Auth.php
class Auth {
  public static function login($user) {
    $_SESSION['user'] = ['id' => $user['id'], 'email' => $user['email']];
  }
  public static function logout() { unset($_SESSION['user']); }
  public static function user() { return $_SESSION['user'] ?? null; }
  public static function check() { return isset($_SESSION['user']); }
}
