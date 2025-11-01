<?php
// /views/layout_top.php
$flashes = Flash::getAll();
$cart_count = 0;
if (!empty($_SESSION['cart'])) {
  foreach ($_SESSION['cart'] as $it) { $cart_count += (int)$it['cantidad']; }
}
$is_admin = Auth::check() && !ClienteAuth::check();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Tienda de Dulces · Kids</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Google Fonts -->
  <link href="<link href="<link href="<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700;800&family=Nunito:wght@400;700;900&display=swap" rel="stylesheet">
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/sketchy/bootstrap.min.css" rel="stylesheet">
  <link href="assets/kids.css" rel="stylesheet">
  <!-- Candy Theme -->  <link href="assets/bubblegum.css" rel="stylesheet">

    <!-- Estilos dulce -->
    <link rel="stylesheet" href="./assets/design-dulceria.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-bubble navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">🍭 Candy Up</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a href="index.php" class="nav-link">Inicio</a></li>
        <li class="nav-item"><a href="index.php?action=lista_dulces" class="nav-link">Productos</a></li>

        <?php if (!$is_admin): ?>
        <li class="nav-item">
          <a href="index.php?action=carrito" class="nav-link">Mi carrito
            <?php if ($cart_count>0): ?>
              <span class="badge badge-candy ms-1"><?= (int)$cart_count ?></span>
            <?php endif; ?>
          </a>
        </li>
        <?php endif; ?>

        <?php if (!empty($_SESSION['menu_enabled'])): ?>
          <li class="nav-item"><a href="index.php?action=lista_clientes" class="nav-link">Clientes</a></li>
          <li class="nav-item"><a href="index.php?action=categorias" class="nav-link">Categorías</a></li>
          <li class="nav-item"><a href="index.php?action=marcas" class="nav-link">Marcas</a></li>
          <li class="nav-item"><a href="index.php?action=agregar_dulce" class="nav-link">Agregar producto</a></li>
        <?php endif; ?>
      </ul>

      <ul class="navbar-nav">
        <?php if (ClienteAuth::check()): ?>
          <li class="nav-item"><a href="index.php?action=mis_pedidos" class="nav-link">Mis pedidos</a></li>
        <?php endif; ?>

        <?php if (!ClienteAuth::check() && !Auth::check()): ?>
          <li class="nav-item"><a href="index.php?action=login_unificado" class="btn btn-light btn-sm">Iniciar sesión</a></li>
        <?php else: ?>
          <?php if (ClienteAuth::check()): ?>
            <li class="nav-item">
              <form method="post" action="index.php?action=cliente_logout">
                <button class="btn btn-outline-light btn-sm me-2">Salir (Cliente)</button>
              </form>
            </li>
          <?php endif; ?>
          <?php if (Auth::check()): ?>
            <li class="nav-item">
              <form method="post" action="index.php?action=logout">
                <button class="btn btn-outline-light btn-sm">Cerrar sesión (Admin)</button>
              </form>
            </li>
          <?php endif; ?>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
  
  </div>
</div>


</div>

<div class="container mt-3">
  <?php foreach ($flashes as $f): ?>
    <div class="alert alert-<?= htmlspecialchars($f['type']) ?>"><?= $f['message'] ?></div>
  <?php endforeach; ?>
</div>
