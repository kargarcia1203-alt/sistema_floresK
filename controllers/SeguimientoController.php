<?php

require_once __DIR__ . '/../models/SeguimientoModel.php';
require_once __DIR__ . '/../models/Conexion.php';

class SeguimientoController
{
    private $modelo;

    public function __construct()
    {
        $conexion = (new Conexion())->conectar();
        $this->modelo = new SeguimientoModel($conexion);
    }

    // 📋 LISTAR SEGUIMIENTOS
    public function index(): void
    {
        $seguimientos = $this->modelo->getSeguimientos();
        include __DIR__ . '/../views/seguimiento/listar.php';
    }

    // ➕ FORM NUEVO SEGUIMIENTO
    public function new(): void
    {
        $pedidos = $this->modelo->getPedidos();
        include __DIR__ . '/../views/seguimiento/new.php';
    }

    // 💾 CREAR SEGUIMIENTO
    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=seguimiento");
            exit;
        }

        $idPedido = $_POST['id_pedido'] ?? null;

        if (!$idPedido) {
            $_SESSION['error'] = "❌ Debes seleccionar un pedido";
            header("Location: index.php?action=seguimiento_new");
            exit;
        }

        $datos = [
            'id_pedido'  => $idPedido,
            'ubicacion'  => htmlspecialchars(trim($_POST['ubicacion'] ?? '')),
            'creado_por' => $_SESSION['user']['id'] ?? null
        ];

        $this->modelo->crear($datos);

        header("Location: index.php?action=seguimiento");
        exit;
    }

    // ✏️ EDITAR FORM
    public function edit(): void
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header("Location: index.php?action=seguimiento");
            exit;
        }

        $seguimiento = $this->modelo->getSeguimiento($id);

        if (!$seguimiento) {
            header("Location: index.php?action=seguimiento");
            exit;
        }

        $pedidos = $this->modelo->getPedidos();

        include __DIR__ . '/../views/seguimiento/edit.php';
    }

    // 🔄 ACTUALIZAR SEGUIMIENTO
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=seguimiento");
            exit;
        }

        $id = $_POST['id_seguimiento'] ?? null;

        if (!$id) {
            header("Location: index.php?action=seguimiento");
            exit;
        }

        $datos = [
            'id_pedido'  => $_POST['id_pedido'] ?? null,
            'estado'     => $_POST['estado'] ?? null,
            'ubicacion'  => htmlspecialchars(trim($_POST['ubicacion'] ?? '')),
            'modificado_por' => $_SESSION['user']['id'] ?? null
        ];

        $this->modelo->actualizar($datos, $id);

        header("Location: index.php?action=seguimiento");
        exit;
    }

    // 🗑 ELIMINAR
    public function delete(): void
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header("Location: index.php?action=seguimiento");
            exit;
        }

        $this->modelo->eliminar($id);

        header("Location: index.php?action=seguimiento");
        exit;
    }
}