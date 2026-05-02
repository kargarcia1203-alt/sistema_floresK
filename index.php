<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ==============================
// BASE CONFIG
// ==============================
require_once __DIR__ . '/config/env.php';
require_once __DIR__ . '/Router.php';

// ==============================
// CONTROLADORES
// ==============================
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/DashboardController.php';
require_once __DIR__ . '/controllers/UsuariosController.php';
require_once __DIR__ . '/controllers/ClientesController.php';
require_once __DIR__ . '/controllers/PedidosController.php';
require_once __DIR__ . '/controllers/VentasController.php';
require_once __DIR__ . '/controllers/DireccionController.php';
require_once __DIR__ . '/controllers/SeguimientoController.php';
require_once __DIR__ . '/controllers/TipoArregloController.php';

// ==============================
// ACTION
// ==============================
$action = $_GET['action'] ?? 'login';

// ==============================
// RUTAS PÚBLICAS
// ==============================
$publicRoutes = ['login', 'login_post'];

// ==============================
// PROTECCIÓN
// ==============================
if (!empty($_SESSION['user']) && $action === 'login') {
    header("Location: index.php?action=dashboard");
    exit;
}

if (empty($_SESSION['user']) && !in_array($action, $publicRoutes)) {
    header("Location: index.php?action=login");
    exit;
}

// ==============================
// HELPERS
// ==============================
require_once __DIR__ . '/helpers/AccessControl.php';

// ==============================
// ROLE-BASED ACCESS CONTROL
// ==============================
AccessControl::enforce($action);

// ==============================
// CONTROLADORES INSTANCIA
// ==============================
$authController        = new AuthController(); 
$dashboardController   = new DashboardController();
$usuariosController    = new UsuariosController();
$clientesController    = new ClientesController();
$pedidosController     = new PedidosController();
$ventasController      = new VentasController();
$direccionController   = new DireccionController();
$seguimientoController = new SeguimientoController();
$tipoController        = new TipoArregloController();

// ==============================
// ROUTER
// ==============================
$router = new Router();

/* ================= AUTH ================= */
$router->add('login', fn() => $authController->loginForm());
$router->add('login_post', fn() => $authController->login());
$router->add('logout', fn() => $authController->logout());

/* ================= DASHBOARD ================= */
$router->add('dashboard', fn() => $dashboardController->index());

/* ================= USUARIOS ================= */
$router->add('usuarios', fn() => $usuariosController->index());
$router->add('usuario_new', fn() => $usuariosController->new());
$router->add('usuario_create', fn() => $usuariosController->create());
$router->add('usuario_edit', fn() => $usuariosController->edit());
$router->add('usuario_update', fn() => $usuariosController->update());
$router->add('usuario_delete', fn() => $usuariosController->delete());
$router->add('usuario_toggle', fn() => $usuariosController->toggle());

/* ================= CLIENTES ================= */
$router->add('clientes', fn() => $clientesController->index());
$router->add('cliente_new', fn() => $clientesController->new());
$router->add('cliente_create', fn() => $clientesController->create());
$router->add('cliente_edit', fn() => $clientesController->edit());
$router->add('cliente_update', fn() => $clientesController->update());
$router->add('cliente_delete', fn() => $clientesController->delete());
$router->add('cliente_toggle', fn() => $clientesController->toggle());

/* ================= PEDIDOS ================= */
$router->add('pedidos', fn() => $pedidosController->index());
$router->add('pedido_new', fn() => $pedidosController->createForm());
$router->add('pedido_create', fn() => $pedidosController->store());
$router->add('pedido_edit', fn() => $pedidosController->edit());
$router->add('pedido_update', fn() => $pedidosController->update());
$router->add('pedido_show', fn() => $pedidosController->show());
$router->add('pedido_delete', fn() => $pedidosController->delete());
$router->add('pedido_status', fn() => $pedidosController->status());
$router->add('pedido_add_product', fn() => $pedidosController->addProduct());
$router->add('pedido_add_product_form', fn() => $pedidosController->showAddProductForm());
$router->add('pedido_delete_detail', fn() => $pedidosController->deleteDetail());

/* ================= VENTAS ================= */
$router->add('ventas', fn() => $ventasController->index());
$router->add('venta_new', fn() => $ventasController->new());
$router->add('venta_create', fn() => $ventasController->create());
$router->add('venta_edit', fn() => $ventasController->edit());
$router->add('venta_update', fn() => $ventasController->update());
$router->add('venta_delete', fn() => $ventasController->delete());
$router->add('venta_status', fn() => $ventasController->status());
$router->add('venta_show', fn() => $ventasController->show());

/* ================= DIRECCIONES ================= */
$router->add('direccion', fn() => $direccionController->index());
$router->add('direccion_new', fn() => $direccionController->new());
$router->add('direccion_create', fn() => $direccionController->create());
$router->add('direccion_edit', fn() => $direccionController->edit());
$router->add('direccion_update', fn() => $direccionController->update());
$router->add('direccion_delete', fn() => $direccionController->delete());
$router->add('direccion_toggle', fn() => $direccionController->toggle());

/* ================= SEGUIMIENTO ================= */
$router->add('seguimiento', fn() => $seguimientoController->index());
$router->add('seguimiento_new', fn() => $seguimientoController->new());
$router->add('seguimiento_create', fn() => $seguimientoController->create());
$router->add('seguimiento_edit', fn() => $seguimientoController->edit());
$router->add('seguimiento_update', fn() => $seguimientoController->update());
$router->add('seguimiento_delete', fn() => $seguimientoController->delete());

/* ================= TIPO ARREGLOS ================= */
$router->add('tipo_arreglos', fn() => $tipoController->index());
$router->add('tipo_new', fn() => $tipoController->new());
$router->add('tipo_create', fn() => $tipoController->create());
$router->add('tipo_edit', fn() => $tipoController->edit());
$router->add('tipo_update', fn() => $tipoController->update());
$router->add('tipo_delete', fn() => $tipoController->delete());
$router->add('tipo_toggle', fn() => $tipoController->toggle());

/* ================= EJECUTAR ================= */
$router->dispatch($action);