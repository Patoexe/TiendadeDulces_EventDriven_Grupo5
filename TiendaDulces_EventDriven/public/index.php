<?php
// /public/index.php
session_start();

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../events/bootstrap.php';
require_once __DIR__ . '/../lib/Auth.php';
require_once __DIR__ . '/../lib/Flash.php';
require_once __DIR__ . '/../lib/ClienteAuth.php';

require_once __DIR__ . '/../handlers/UserHandler.php';
require_once __DIR__ . '/../handlers/DulceHandler.php';
require_once __DIR__ . '/../handlers/CategoriaHandler.php';
require_once __DIR__ . '/../handlers/MarcaHandler.php';
require_once __DIR__ . '/../handlers/ClienteHandler.php';
require_once __DIR__ . '/../handlers/ClienteUserHandler.php';
require_once __DIR__ . '/../handlers/CarritoHandler.php';
require_once __DIR__ . '/../handlers/PedidoHandler.php';

// --- Setup automático de usuario admin demo si no existe ---
try {
  $count = $pdo->query("SELECT COUNT(*) AS c FROM users")->fetch()['c'] ?? 0;
  if ((int)$count === 0) {
    $email = 'admin@example.com';
    $hash = password_hash('123456', PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("INSERT INTO users (email, password_hash) VALUES (:e,:h)");
    $stmt->execute([':e' => $email, ':h' => $hash]);
  }
} catch (Throwable $e) {}

$userHandler      = new UserHandler($pdo);
$dulceHandler     = new DulceHandler($pdo);
$categoriaHandler = new CategoriaHandler($pdo);
$marcaHandler     = new MarcaHandler($pdo);
$clienteHandler   = new ClienteHandler($pdo);
$clienteUser      = new ClienteUserHandler($pdo);
$pedidoHandler    = new PedidoHandler($pdo);

$action = $_GET['action'] ?? 'home';

// Helpers
function forbid_admin_buy() {
  if (Auth::check() && !ClienteAuth::check()) {
    Flash::push('danger','Los administradores no pueden realizar compras.');
    header('Location: index.php?action=lista_dulces'); exit;
  }
}

// Ruteo de "comandos" (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  switch ($action) {
    case 'login_unificado':
      $tipo = $_POST['tipo'] ?? '';
      $email = $_POST['email'] ?? '';
      $pass = $_POST['password'] ?? '';
      if ($tipo === 'admin') {
        $ok = $userHandler->login($email, $pass);
        if (!$ok) Flash::push('danger','Credenciales de administrador inválidas');
        header('Location: index.php'); exit;
      } elseif ($tipo === 'cliente') {
        $ok = $clienteUser->login($email, $pass);
        if (!$ok) Flash::push('danger','Credenciales de cliente inválidas');
        header('Location: index.php'); exit;
      } else {
        Flash::push('danger','Tipo de inicio de sesión no reconocido');
        header('Location: index.php?action=login_unificado'); exit;
      }

    case 'logout':
      $userHandler->logout();
      header('Location: index.php'); exit;

    case 'cliente_logout':
      $clienteUser->logout();
      header('Location: index.php'); exit;

    case 'cliente_registro':
      $ok = $clienteUser->registrar(
        trim($_POST['nombres']), trim($_POST['apellidos']), trim($_POST['email']),
        $_POST['password'], $_POST['telefono'] ?? null
      );
      if (!$ok) Flash::push('danger','No se pudo registrar el cliente (¿email ya existe?)');
      header('Location: index.php?action=login_unificado'); exit;

    case 'agregar_categoria':
      $categoriaHandler->crear($_POST['nombre'], $_POST['descripcion'] ?? null, $_POST['color'] ?? null, $_POST['icono'] ?? null);
      header('Location: index.php?action=categorias'); exit;

    case 'editar_categoria':
      $id = intval($_GET['id'] ?? 0);
      $categoriaHandler->editar($id, $_POST['nombre'], $_POST['descripcion'] ?? null, $_POST['color'] ?? null, $_POST['icono'] ?? null);
      header('Location: index.php?action=categorias'); exit;

    case 'agregar_marca':
      $marcaHandler->crear($_POST['nombre']);
      header('Location: index.php?action=marcas'); exit;

    case 'editar_marca':
      $id = intval($_GET['id'] ?? 0);
      $marcaHandler->editar($id, $_POST['nombre']);
      header('Location: index.php?action=marcas'); exit;

    case 'agregar_dulce':
      $dulceHandler->agregar(
        trim($_POST['nombre']), floatval($_POST['precio']),
        intval($_POST['categoria_id']), intval($_POST['marca_id']),
        !empty($_POST['imagen_url']) ? trim($_POST['imagen_url']) : null
      );
      header('Location: index.php?action=lista_dulces'); exit;

    case 'editar_dulce':
      $id = intval($_GET['id'] ?? 0);
      $ok = $dulceHandler->editar(
        $id, trim($_POST['nombre']), floatval($_POST['precio']),
        intval($_POST['categoria_id']), intval($_POST['marca_id']),
        !empty($_POST['imagen_url']) ? trim($_POST['imagen_url']) : null
      );
      if (!$ok) {
        Flash::push('danger','No se pudo actualizar el producto.');
      } else {
        Flash::push('success','Producto actualizado correctamente.');
      }
      header('Location: index.php?action=lista_dulces'); exit;

    case 'agregar_cliente':
      $clienteHandler->crear(
        trim($_POST['nombres']), trim($_POST['apellidos']),
        $_POST['email'] ?? null, $_POST['telefono'] ?? null, $_POST['direccion'] ?? null
      );
      header('Location: index.php?action=lista_clientes'); exit;

    case 'editar_cliente':
      $id = intval($_GET['id'] ?? 0);
      $clienteHandler->editar(
        $id, trim($_POST['nombres']), trim($_POST['apellidos']),
        $_POST['email'] ?? null, $_POST['telefono'] ?? null, $_POST['direccion'] ?? null
      );
      header('Location: index.php?action=lista_clientes'); exit;

    case 'confirmar_pedido':
      forbid_admin_buy();
      if (!ClienteAuth::check()) { header('Location: index.php?action=login_unificado'); exit; }
      $items = CarritoHandler::items();
      $pedido_id = $pedidoHandler->crearPedido((int)ClienteAuth::cliente()['id'], $items);
      if ($pedido_id) {
        CarritoHandler::clear();
        header('Location: index.php?action=ver_pedido&id=' . $pedido_id); exit;
      } else {
        Flash::push('danger','No se pudo crear el pedido.');
        header('Location: index.php?action=checkout'); exit;
      }

        case 'eliminar_dulce':
      $id = intval($_POST['id'] ?? $_GET['id'] ?? 0);
      $ok = $dulceHandler->eliminar($id);
      if ($ok) {
        Flash::push('success','Producto eliminado.');
      } else {
        Flash::push('danger','No se pudo eliminar (ya no existe o ID inválido).');
      }
      header('Location: index.php?action=lista_dulces'); exit;

    case 'eliminar_categoria':
      $id = intval($_GET['id'] ?? 0);
      $categoriaHandler->eliminar($id);
      Flash::push('success','Categoría eliminada.');
      header('Location: index.php?action=categorias'); exit;

    case 'eliminar_marca':
      $id = intval($_GET['id'] ?? 0);
      $marcaHandler->eliminar($id);
      Flash::push('success','Marca eliminada.');
      header('Location: index.php?action=marcas'); exit;

    case 'eliminar_cliente':
      $id = intval($_GET['id'] ?? 0);
      $clienteHandler->eliminar($id);
      Flash::push('success','Cliente eliminado.');
      header('Location: index.php?action=lista_clientes'); exit;

    default: break;
  }
}

// Acciones GET "idempotentes"
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  if ($action === 'agregar_carrito') {
    forbid_admin_buy();
    $id = intval($_GET['id'] ?? 0);
    $prod = $dulceHandler->obtener($id);
    if ($prod) {
      CarritoHandler::add($prod['id'], $prod['nombre'], (float)$prod['precio'], $prod['imagen_url'] ?? null);
      Flash::push('success','Producto añadido al carrito.');
    } else {
      Flash::push('danger','Producto no encontrado.');
    }
    header('Location: index.php?action=carrito'); exit;
  }
  if ($action === 'quitar_carrito') {
    forbid_admin_buy();
    $id = intval($_GET['id'] ?? 0);
    CarritoHandler::remove($id);
    Flash::push('info','Producto quitado del carrito.');
    header('Location: index.php?action=carrito'); exit;
  }
}

// Vistas
include __DIR__ . '/../views/layout_top.php';

switch ($action) {
  case 'home':            include __DIR__ . '/../views/home.php'; break;

  case 'login_unificado': include __DIR__ . '/../views/login_unificado.php'; break;
  case 'cliente_registro':include __DIR__ . '/../views/cliente_registro.php'; break;

  case 'lista_dulces':    $dulces = $dulceHandler->listar();
                          include __DIR__ . '/../views/lista_dulces.php'; break;
  case 'agregar_dulce':   $cats = $categoriaHandler->listar();
                          $marcas = $marcaHandler->listar();
                          include __DIR__ . '/../views/agregar_dulce.php'; break;
  case 'editar_dulce':    $id = intval($_GET['id'] ?? 0);
                          $dulce = $dulceHandler->obtener($id);
                          if (!$dulce) {
                            Flash::push('danger','Producto no encontrado.');
                            echo "<div class='container mt-4'><div class='alert alert-danger'>Producto no encontrado.</div></div>";
                          } else {
                            $cats = $categoriaHandler->listar();
                            $marcas = $marcaHandler->listar();
                            include __DIR__ . '/../views/editar_dulce.php';
                          }
                          break;

  case 'categorias':      $categorias = $categoriaHandler->listar();
                          include __DIR__ . '/../views/lista_categorias.php'; break;
  case 'agregar_categoria': include __DIR__ . '/../views/agregar_categoria.php'; break;
  case 'editar_categoria': $id = intval($_GET['id'] ?? 0);
                          $categoria = $categoriaHandler->obtener($id);
                          include __DIR__ . '/../views/editar_categoria.php'; break;

  case 'marcas':          $marcas = $marcaHandler->listar();
                          include __DIR__ . '/../views/lista_marcas.php'; break;
  case 'agregar_marca':   include __DIR__ . '/../views/agregar_marca.php'; break;
  case 'editar_marca':    $id = intval($_GET['id'] ?? 0);
                          $marca = $marcaHandler->obtener($id);
                          include __DIR__ . '/../views/editar_marca.php'; break;

  case 'lista_clientes':  $clientes = $clienteHandler->listar();
                          include __DIR__ . '/../views/lista_clientes.php'; break;
  case 'agregar_cliente': include __DIR__ . '/../views/agregar_cliente.php'; break;
  case 'editar_cliente':  $id = intval($_GET['id'] ?? 0);
                          $cliente = $clienteHandler->obtener($id);
                          include __DIR__ . '/../views/editar_cliente.php'; break;

  case 'carrito':         forbid_admin_buy();
                          $items = CarritoHandler::items();
                          include __DIR__ . '/../views/carrito.php'; break;
  case 'checkout':        forbid_admin_buy();
                          if (!ClienteAuth::check()) { header('Location: index.php?action=login_unificado'); exit; }
                          $items = CarritoHandler::items();
                          include __DIR__ . '/../views/checkout.php'; break;
  case 'mis_pedidos':     forbid_admin_buy();
                          if (!ClienteAuth::check()) { header('Location: index.php?action=login_unificado'); exit; }
                          $pedidos = $pedidoHandler->listarPorCliente((int)ClienteAuth::cliente()['id']);
                          include __DIR__ . '/../views/mis_pedidos.php'; break;
  case 'ver_pedido':      forbid_admin_buy();
                          if (!ClienteAuth::check()) { header('Location: index.php?action=login_unificado'); exit; }
                          $pedido_id = intval($_GET['id'] ?? 0);
                          $items = $pedidoHandler->itemsDePedido($pedido_id);
                          include __DIR__ . '/../views/ver_pedido.php'; break;

  default: echo "<div class='container mt-4'><div class='alert alert-warning'>Ruta no encontrada.</div></div>";
}

include __DIR__ . '/../views/layout_bottom.php';
