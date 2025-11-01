<?php
// /lib/Flash.php
class Flash {
  public static function push($type, $message) {
    if (!isset($_SESSION['flash'])) $_SESSION['flash'] = [];
    $_SESSION['flash'][] = ['type'=>$type, 'message'=>$message];
  }
  public static function getAll() {
    $msgs = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $msgs;
  }
}
