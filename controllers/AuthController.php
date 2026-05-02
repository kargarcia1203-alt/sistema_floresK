<?php

require_once __DIR__ . '/../models/AuthModel.php';
require_once __DIR__ . '/../models/Conexion.php';

class AuthController
{
    private $modelo;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $conexion = (new Conexion())->conectar();
        $this->modelo = new AuthModel($conexion);
    }

    public function loginForm(): void
    {
        include __DIR__ . '/../views/auth/login.php';
    }

    public function login(): void
    {
        // Validar método
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=login");
            exit;
        }

        // Capturar datos
        $username = trim($_POST['username'] ?? '');
        $clave    = trim($_POST['clave'] ?? '');

        // Validar vacíos
        if (empty($username) || empty($clave)) {
            $error = "❌ Debes ingresar usuario y contraseña";
            include __DIR__ . '/../views/auth/login.php';
            return;
        }

        // Buscar usuario
        $usuario = $this->modelo->getUsuarioPorUsername($username);

        if ($usuario) {

            // Validar estado del usuario
            $estado = (int)($usuario['estado'] ?? 0);

            if ($estado === 0) {
                $error = "❌ Usuario inactivo. Contacta al administrador.";
                include __DIR__ . '/../views/auth/login.php';
                return;
            }

            if ($estado === 2) {
                $error = "❌ Usuario eliminado. No puedes acceder.";
                include __DIR__ . '/../views/auth/login.php';
                return;
            }

            // Verifica si está en hash o texto plano
            $loginValido = password_verify($clave, $usuario['clave']) || $clave === $usuario['clave'];

            if ($loginValido) {

                session_regenerate_id(true);

                $_SESSION['user'] = [
                    'id'     => $usuario['id_usuario'],
                    'codigo' => $usuario['codigo'],
                    'nombre' => $usuario['nombre'],
                    'rol'    => $usuario['id_rol']
                ];

                header("Location: index.php?action=dashboard");
                exit;
            }
        }

        $error = "❌ Credenciales incorrectas";
        include __DIR__ . '/../views/auth/login.php';
    }

    public function logout(): void
    {
        $_SESSION = [];

        session_unset();
        session_destroy();

        header("Location: index.php?action=login");
        exit;
    }
}