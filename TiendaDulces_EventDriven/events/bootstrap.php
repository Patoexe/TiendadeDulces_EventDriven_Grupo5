<?php
// /events/bootstrap.php
require_once __DIR__ . '/EventDispatcher.php';
require_once __DIR__ . '/EventNames.php';

// Cargar listeners
require_once __DIR__ . '/../listeners/OnUserLoggedIn.php';
require_once __DIR__ . '/../listeners/OnUserLoggedOut.php';
require_once __DIR__ . '/../listeners/OnDulceAgregado.php';
require_once __DIR__ . '/../listeners/OnDulceEditado.php';
require_once __DIR__ . '/../listeners/OnCategoriaCreada.php';
require_once __DIR__ . '/../listeners/OnCategoriaEditada.php';
require_once __DIR__ . '/../listeners/OnMarcaCreada.php';
require_once __DIR__ . '/../listeners/OnMarcaEditada.php';
require_once __DIR__ . '/../listeners/OnClienteCreado.php';
require_once __DIR__ . '/../listeners/OnClienteEditado.php';
require_once __DIR__ . '/../listeners/OnPedidoCreado.php';

$dispatcher = EventDispatcher::instance();

// Registro centralizado
$dispatcher->addListener(EventNames::USER_LOGGED_IN,  new OnUserLoggedIn());
$dispatcher->addListener(EventNames::USER_LOGGED_OUT, new OnUserLoggedOut());

$dispatcher->addListener(EventNames::DULCE_AGREGADO,  new OnDulceAgregado());
$dispatcher->addListener(EventNames::DULCE_EDITADO,   new OnDulceEditado());

$dispatcher->addListener(EventNames::CATEGORIA_CREADA,new OnCategoriaCreada());
$dispatcher->addListener(EventNames::CATEGORIA_EDITADA,new OnCategoriaEditada());
$dispatcher->addListener(EventNames::MARCA_CREADA,    new OnMarcaCreada());
$dispatcher->addListener(EventNames::MARCA_EDITADA,   new OnMarcaEditada());

$dispatcher->addListener(EventNames::CLIENTE_CREADO,  new OnClienteCreado());
$dispatcher->addListener(EventNames::CLIENTE_EDITADO, new OnClienteEditado());

$dispatcher->addListener(EventNames::PEDIDO_CREADO,   new OnPedidoCreado());

// Helper para obtener dispatcher
function dispatcher(): EventDispatcher { return EventDispatcher::instance(); }
