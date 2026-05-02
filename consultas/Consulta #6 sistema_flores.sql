<?php

require_once __DIR__ . '/../models/Conexion.php';

class UsuariosController
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = (new Conexion())->connect();

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit;
        }
    }

    // 📋 LISTAR USUARIOS
    public function index(): void
    {
        $sql = "SELECT u.id_usuario, u.codigo, u.nombre, u.username, u.estado, 
                       r.nombre AS rol
                FROM usuarios u
                LEFT JOIN roles r ON u.id_rol = r.id_rol";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();

        $usuarios = $stmt->fetchAll();

        require __DIR__ . '/../views/usuarios/listar_usuarios.php';
    }

    // ➕ FORM CREAR
    public function new(): void
    {
        // traer roles (IMPORTANTE por tu FK)
        $sql = "SELECT id_rol, nombre FROM roles WHERE estado = 1";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();

        $roles = $stmt->fetchAll();

        require __DIR__ . '/../views/usuarios/nuevo_usuario.php';
    }

    // 💾 GUARDAR USUARIO
    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=usuarios");
            exit;
        }

        $sql = "INSERT INTO usuarios (codigo, nombre, username, clave, estado, id_rol)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conexion->prepare($sql);

        $stmt->execute([
            $_POST['codigo'],
            $_POST['nombre'],
            $_POST['username'],
            password_hash($_POST['clave'], PASSWORD_BCRYPT),
            1,
            $_POST['id_rol']
        ]);

        header("Location: index.php?action=usuarios");
        exit;
    }

    // ✏️ EDITAR USUARIO
    public function edit(): void
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header("Location: index.php?action=usuarios");
            exit;
        }

        // usuario
        $sql = "SELECT * FROM usuarios WHERE id_usuario = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([$id]);
        $usuario = $stmt->fetch();

        // roles
        $sqlRoles = "SELECT id_rol, nombre FROM roles WHERE estado = 1";
        $stmtRoles = $this->conexion->prepare($sqlRoles);
        $stmtRoles->execute();
        $roles = $stmtRoles->fetchAll();

        require __DIR__ . '/../views/usuarios/editar_usuario.php';
    }

    // 🔄 ACTUALIZAR
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=usuarios");
            exit;
        }

        $sql = "UPDATE usuarios 
                SET codigo = ?, nombre = ?, username = ?, id_rol = ?, estado = ?
                WHERE id_usuario = ?";

        $stmt = $this->conexion->prepare($sql);

        $stmt->execute([
            $_POST['codigo'],
            $_POST['nombre'],
            $_POST['username'],
            $_POST['id_rol'],
            $_POST['estado'],
            $_POST['id_usuario']
        ]);

        header("Location: index.php?action=usuarios");
        exit;
    }

    // ❌ ELIMINAR
    public function delete(): void
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header("Location: index.php?action=usuarios");
            exit;
        }

        // ⚠️ validación por FK (seguridad)
        $sql = "DELETE FROM usuarios WHERE id_usuario = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([$id]);

        header("Location: index.php?action=usuarios");
        exit;
    }
}