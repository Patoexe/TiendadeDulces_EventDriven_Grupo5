<?php
// /events/EventDispatcher.php
class EventDispatcher {
  private static $instance = null;
  private array $listeners = [];

  public static function instance(): EventDispatcher {
    if (!self::$instance) self::$instance = new self();
    return self::$instance;
  }

  public function addListener(string $eventName, callable $listener): void {
    $this->listeners[$eventName][] = $listener;
  }

  public function dispatch(string $eventName, array $payload = []): void {
    if (empty($this->listeners[$eventName])) return;
    foreach ($this->listeners[$eventName] as $listener) {
      $listener($payload, $eventName);
    }
  }
}
