<?php
class CarritoHandler {
  public static function add(int $id, string $nombre, float $precio, ?string $imagen_url=null): void {
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (!isset($_SESSION['cart'][$id])) {
      $_SESSION['cart'][$id] = ['id'=>$id,'nombre'=>$nombre,'precio'=>$precio,'cantidad'=>1,'imagen_url'=>$imagen_url];
    } else {
      $_SESSION['cart'][$id]['cantidad'] += 1;
    }
  }
  public static function remove(int $id): void {
    if (isset($_SESSION['cart'][$id])) unset($_SESSION['cart'][$id]);
  }
  public static function clear(): void { unset($_SESSION['cart']); }
  public static function items(): array { return $_SESSION['cart'] ?? []; }
  public static function total(): float {
    $t = 0.0;
    foreach (self::items() as $it) { $t += $it['precio'] * $it['cantidad']; }
    return $t;
  }
}
