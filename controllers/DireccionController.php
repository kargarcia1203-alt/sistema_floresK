<?php

require_once __DIR__ . '/../models/DireccionModel.php';
require_once __DIR__ . '/../models/Conexion.php';

class DireccionController
{
    private $modelo;

    public function __construct()
    {
        $conexion = (new Conexion())->conectar();
        $this->modelo = new DireccionModel($conexion);
    }

    // 📋 LISTAR DIRECCIONES
    public function index(): void
    {
        $direcciones = $this->modelo->getDirecciones();
        include __DIR__ . '/../views/direccion/listar.php';
    }

    // ➕ FORM NUEVO
    public function new(): void
    {
        $pedidos = $this->modelo->getPedidos();
        include __DIR__ . '/../views/direccion/new.php';
    }

    // 💾 CREAR DIRECCIÓN
    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=direccion");
            exit;
        }

        $datos = [
            'id_pedido'  => $_POST['id_pedido'] ?? null,
            'direccion'  => htmlspecialchars(trim($_POST['direccion'] ?? '')),
            'referencia' => htmlspecialchars(trim($_POST['referencia'] ?? '')),
            'id_usuario_creador' => $_SESSION['user']['id'] ?? null
        ];

        // ❌ validación básica
        if (!$datos['id_pedido'] || $datos['direccion'] === '') {
            $_SESSION['error'] = "❌ Datos incompletos";
            header("Location: index.php?action=direccion_new");
            exit;
        }

        $this->modelo->crear($datos);

        header("Location: index.php?action=direccion");
        exit;
    }

    // ✏️ EDITAR FORM
    public function edit(): void
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header("Location: index.php?action=direccion");
            exit;
        }

        $direccion = $this->modelo->getDireccion($id);

        if (!$direccion) {
            header("Location: index.php?action=direccion");
            exit;
        }

        include __DIR__ . '/../views/direccion/edit.php';
    }

    // 🔄 ACTUALIZAR
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=direccion");
            exit;
        }

        $id = $_POST['id_direccion'] ?? null;

        if (!$id) {
            header("Location: index.php?action=direccion");
            exit;
        }

        $datos = [
            'direccion'  => htmlspecialchars(trim($_POST['direccion'] ?? '')),
            'referencia' => htmlspecialchars(trim($_POST['referencia'] ?? '')),
            'estado'     => $_POST['estado'] ?? 1,
            'modificado_por' => $_SESSION['user']['id'] ?? null
        ];

        $this->modelo->actualizar($datos, $id);

        header("Location: index.php?action=direccion");
        exit;
    }

    // 🗑 ELIMINAR
    public function delete(): void
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header("Location: index.php?action=direccion");
            exit;
        }

        $this->modelo->eliminar($id);

        header("Location: index.php?action=direccion");
        exit;
    }

    // 🔄 ACTIVAR / INACTIVAR
    public function toggle(): void
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header("Location: index.php?action=direccion");
            exit;
        }

        $this->modelo->toggleEstado((int)$id);

        header("Location: index.php?action=direccion");
        exit;
    }
}