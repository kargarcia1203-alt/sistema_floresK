<?php

require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../models/Conexion.php';

class UsuariosController {

    private $modelo;

    public function __construct()
    {
        $conexion = (new Conexion())->conectar();
        $this->modelo = new UsuarioModel($conexion);
    }

    /* =========================
        LISTAR
    ========================= */
    public function index(): void
    {
        $usuarios = $this->modelo->getUsuarios();
        require __DIR__ . '/../views/usuarios/listar_usuarios.php';
    }

    /* =========================
        NEW
    ========================= */
    public function new(): void
    {
        require __DIR__ . '/../views/usuarios/new.php';
    }

    /* =========================
        EDIT
    ========================= */
    public function edit(): void
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php?action=usuarios');
            exit;
        }

        $usuario = $this->modelo->getUsuario($id);
        require __DIR__ . '/../views/usuarios/edit.php';
    }

    /* =========================
        CREATE
    ========================= */
    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=usuarios');
            exit;
        }

        $datos = [
            'codigo'   => trim($_POST['codigo']),
            'nombre'   => trim($_POST['nombre']),
            'username' => trim($_POST['username']),
            'clave'    => password_hash($_POST['clave'], PASSWORD_BCRYPT),
            'estado'   => 1,
            'id_rol'   => $_POST['id_rol']
        ];

        $this->modelo->crearUsuario($datos);

        header('Location: index.php?action=usuarios');
        exit;
    }

    /* =========================
        UPDATE
    ========================= */
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=usuarios');
            exit;
        }

        $id = $_POST['id_usuario'];

        $datos = [
            'codigo'   => trim($_POST['codigo']),
            'nombre'   => trim($_POST['nombre']),
            'username' => trim($_POST['username']),
            'clave'    => !empty($_POST['clave']) ? password_hash($_POST['clave'], PASSWORD_BCRYPT) : '',
            'estado'   => $_POST['estado'],
            'id_rol'   => $_POST['id_rol']
        ];

        $this->modelo->actualizarUsuario($id, $datos);

        header('Location: index.php?action=usuarios');
        exit;
    }

    /* =========================
        DELETE
    ========================= */
    public function delete(): void
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php?action=usuarios');
            exit;
        }

        $this->modelo->eliminarUsuario($id);

        header('Location: index.php?action=usuarios');
        exit;
    }

    /* =========================
        TOGGLE ESTADO (ACTIVO / INACTIVO)
    ========================= */
    public function toggle(): void
    {
        $id = $_GET['id'] ?? null;

        if ($id) {
            $this->modelo->toggleEstado($id);
        }

        header('Location: index.php?action=usuarios');
        exit;
    }
}