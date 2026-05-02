<?php

require_once __DIR__ . '/../models/PedidoModel.php';
require_once __DIR__ . '/../models/Conexion.php';

class PedidosController
{
    private $model;

    public function __construct()
    {
        $this->model = new PedidoModel((new Conexion())->conectar());
    }

    // 📋 LISTAR PEDIDOS
    public function index(): void
    {
        $pedidos = $this->model->getPedidos();
        include __DIR__ . "/../views/pedidos/listar_pedidos.php";
    }

    // ➕ FORM CREAR PEDIDO
    public function createForm(): void
    {
        $clientes = $this->model->getClientes();
        include __DIR__ . "/../views/pedidos/new.php";
    }

    // 💾 GUARDAR PEDIDO
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=pedidos");
            exit;
        }

        $idCliente = $_POST['id_cliente'] ?? null;

        if (!$idCliente) {
            $_SESSION['error'] = "❌ Debes seleccionar un cliente";
            header("Location: index.php?action=pedido_new");
            exit;
        }

        $id = $this->model->crearPedido(
            $idCliente,
            $_SESSION['user']['id'] ?? null
        );

        header("Location: index.php?action=pedido_show&id=" . $id);
        exit;
    }

    // 👁 VER PEDIDO COMPLETO
    public function show(): void
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header("Location: index.php?action=pedidos");
            exit;
        }

        $data = $this->model->getPedidoCompleto($id);

        if (!$data) {
            header("Location: index.php?action=pedidos");
            exit;
        }

        include __DIR__ . "/../views/pedidos/show.php";
    }

    // ✏️ EDITAR PEDIDO
    public function edit(): void
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header("Location: index.php?action=pedidos");
            exit;
        }

        $pedido = $this->model->getPedido($id);
        $clientes = $this->model->getClientes();
        $detalles = $this->model->getDetallePedido($id);

        include __DIR__ . "/../views/pedidos/edit.php";
    }

    // 🔄 ACTUALIZAR PEDIDO
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=pedidos");
            exit;
        }

        $id = $_POST['id_pedido'] ?? null;
        $idCliente = $_POST['id_cliente'] ?? null;
        $estado = $_POST['estado'] ?? null;

        if (!$id || !$idCliente) {
            $_SESSION['error'] = "Datos incompletos";
            header("Location: index.php?action=pedido_edit&id=" . $id);
            exit;
        }

        $datos = [
            'id_cliente' => $idCliente
        ];

        $this->model->actualizarPedido((int)$id, $datos);

        if (!empty($estado)) {
            $this->model->cambiarEstado((int)$id, $estado);
        }

        $_SESSION['success'] = "Pedido actualizado correctamente";

        header("Location: index.php?action=pedidos");
        exit;
    }

    // 🗑 ELIMINAR PEDIDO
    public function delete(): void
    {
        $id = $_GET['id'] ?? null;

        if ($id) {
            $this->model->eliminarPedido((int)$id);
        }

        header("Location: index.php?action=pedidos");
        exit;
    }

    // ➕ FORM AGREGAR PRODUCTO
    public function showAddProductForm(): void
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header("Location: index.php?action=pedidos");
            exit;
        }

        $id_pedido = $id;
        include __DIR__ . "/../views/pedidos/add_product.php";
    }

    // ➕ AGREGAR PRODUCTO AL PEDIDO
    public function addProduct(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=pedidos");
            exit;
        }

        $idPedido = $_POST['id_pedido'] ?? null;

        if (!$idPedido) {
            header("Location: index.php?action=pedidos");
            exit;
        }

        $this->model->agregarProducto(
            $idPedido,
            $_POST['id_tipo'],
            $_POST['cantidad'],
            $_POST['precio']
        );

        header("Location: index.php?action=pedido_edit&id=" . $idPedido);
        exit;
    }

    // � ELIMINAR DETALLE DEL PEDIDO
    public function deleteDetail(): void
    {
        $id = $_GET['id'] ?? null;
        $idPedido = $_GET['pedido'] ?? null;

        if (!$id || !$idPedido) {
            header("Location: index.php?action=pedidos");
            exit;
        }

        $this->model->eliminarDetallePedido((int)$id);

        header("Location: index.php?action=pedido_edit&id=" . $idPedido);
        exit;
    }

    // �🔄 CAMBIAR ESTADO DEL PEDIDO
    public function status(): void
    {
        $id = $_GET['id'] ?? null;
        $estado = $_GET['estado'] ?? null;

        if (!$id || !$estado) {
            header("Location: index.php?action=pedidos");
            exit;
        }

        $this->model->cambiarEstado($id, $estado);

        header("Location: index.php?action=pedidos");
        exit;
    }
}