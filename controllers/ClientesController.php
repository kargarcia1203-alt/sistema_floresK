<?php

require_once __DIR__ . '/../models/ClienteModel.php';
require_once __DIR__ . '/../models/Conexion.php';

class ClientesController
{
    private $modelo;

    public function __construct()
    {
        $conexion = (new Conexion())->conectar();
        $this->modelo = new ClienteModel($conexion);
    }

    // 📋 LISTAR
    public function index(): void
    {
        $clientes = $this->modelo->getClientes();
        require __DIR__ . '/../views/clientes/listar_clientes.php';
    }

    // ➕ NEW
    public function new(): void
    {
        require __DIR__ . '/../views/clientes/new.php';
    }

    // 💾 CREATE
    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=clientes');
            exit;
        }

        $nombre = trim($_POST['nombre'] ?? '');

        if ($nombre === '') {
            $_SESSION['error'] = "El nombre es obligatorio";
            header('Location: index.php?action=cliente_new');
            exit;
        }

        $datos = [
            'nombre'              => $nombre,
            'telefono'            => trim($_POST['telefono'] ?? ''),
            'correo'              => trim($_POST['correo'] ?? ''),
            'estado'              => 1,
            'id_usuario_creador'  => $_SESSION['user']['id'] ?? null
        ];

        $this->modelo->crearCliente($datos);

        header('Location: index.php?action=clientes');
        exit;
    }

    // ✏️ EDIT
    public function edit(): void
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php?action=clientes');
            exit;
        }

        $cliente = $this->modelo->getCliente($id);

        require __DIR__ . '/../views/clientes/edit.php';
    }

    // 🔄 UPDATE
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=clientes');
            exit;
        }

        $id = $_POST['id_cliente'] ?? null;

        if (!$id) {
            header('Location: index.php?action=clientes');
            exit;
        }

        $datos = [
            'nombre'         => trim($_POST['nombre']),
            'telefono'       => trim($_POST['telefono']),
            'correo'         => trim($_POST['correo']),
            'estado'         => $_POST['estado'] ?? 1,
            'modificado_por' => $_SESSION['user']['id'] ?? null
        ];

        $this->modelo->actualizarCliente($datos, $id);

        header('Location: index.php?action=clientes');
        exit;
    }

    // 🗑 DELETE
    public function delete(): void
    {
        $id = $_GET['id'] ?? null;

        if ($id) {
            $this->modelo->eliminarCliente($id);
        }

        header('Location: index.php?action=clientes');
        exit;
    }

    // 🔁 TOGGLE ESTADO
    public function toggle(): void
    {
        $id = $_GET['id'] ?? null;

        if ($id) {
            $this->modelo->toggleEstado($id);
        }

        header('Location: index.php?action=clientes');
        exit;
    }
}