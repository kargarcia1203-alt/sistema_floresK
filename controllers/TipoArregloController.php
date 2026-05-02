<?php

require_once __DIR__ . '/../models/TipoArregloModel.php';
require_once __DIR__ . '/../models/Conexion.php';

class TipoArregloController
{
    private $modelo;

    public function __construct()
    {
        $conexion = (new Conexion())->conectar();
        $this->modelo = new TipoArregloModel($conexion);
    }

    public function index(): void
    {
        $tipos = $this->modelo->getAll();
        include __DIR__ . '/../views/tipo_arreglos/listar.php';
    }

    public function new(): void
    {
        include __DIR__ . '/../views/tipo_arreglos/new.php';
    }

    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=tipo_arreglos");
            exit;
        }

        $nombre = trim($_POST['nombre'] ?? '');
        
        if (empty($nombre)) {
            $_SESSION['error'] = "❌ El nombre es obligatorio";
            header("Location: index.php?action=tipo_new");
            exit;
        }

        $datos = [
            'nombre' => $nombre,
            'descripcion' => trim($_POST['descripcion'] ?? ''),
            'precio_base' => $_POST['precio'] ?? 0,
            'id_usuario_creador' => $_SESSION['user']['id'] ?? null
        ];

        $this->modelo->crear($datos);

        header("Location: index.php?action=tipo_arreglos");
        exit;
    }

    public function edit(): void
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header("Location: index.php?action=tipo_arreglos");
            exit;
        }

        $tipo = $this->modelo->getById($id);

        if (!$tipo) {
            header("Location: index.php?action=tipo_arreglos");
            exit;
        }

        include __DIR__ . '/../views/tipo_arreglos/edit.php';
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=tipo_arreglos");
            exit;
        }

        $id = $_POST['id_tipo'] ?? null;
        $nombre = trim($_POST['nombre'] ?? '');
        $estado = $_POST['estado'] ?? '1';

        if (!$id || empty($nombre)) {
            header("Location: index.php?action=tipo_arreglos");
            exit;
        }

        if (!in_array($estado, ['1', '0'], true)) {
            $estado = '1';
        }

        $datos = [
            'nombre' => $nombre,
            'descripcion' => trim($_POST['descripcion'] ?? ''),
            'precio_base' => $_POST['precio'] ?? 0,
            'estado' => $estado,
            'id_usuario_modificador' => $_SESSION['user']['id'] ?? null
        ];

        $this->modelo->actualizar($datos, (int)$id);

        header("Location: index.php?action=tipo_arreglos");
        exit;
    }

    public function delete(): void
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header("Location: index.php?action=tipo_arreglos");
            exit;
        }

        $this->modelo->eliminar($id);

        header("Location: index.php?action=tipo_arreglos");
        exit;
    }

    public function toggle(): void
    {
        $id = $_GET['id'] ?? null;
        $estado = $_GET['estado'] ?? '0';

        if (!$id || !in_array($estado, ['1', '0'], true)) {
            header("Location: index.php?action=tipo_arreglos");
            exit;
        }

        $this->modelo->toggleEstado($id, $estado);

        header("Location: index.php?action=tipo_arreglos");
        exit;
    }
}