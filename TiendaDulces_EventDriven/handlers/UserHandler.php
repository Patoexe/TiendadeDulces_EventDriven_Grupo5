<?php
// /handlers/UserHandler.php
require_once __DIR__ . '/../events/bootstrap.php';
require_once __DIR__ . '/../lib/Auth.php';

class UserHandler {
  public function __construct(private PDO $conn) {}

  public function login(string $email, string $password): bool {
    $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
    $stmt->execute([':email'=>$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
      Auth::login($user);
      dispatcher()->dispatch(EventNames::USER_LOGGED_IN, ['user_id'=>$user['id'], 'email'=>$email]);
      return true;
    }
    return false;
  }

  public function logout(): void {
    $u = Auth::user();
    Auth::logout();
    dispatcher()->dispatch(EventNames::USER_LOGGED_OUT, ['prev_user'=>$u['email'] ?? null]);
  }
}
