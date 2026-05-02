<?php

class Conexion {

    private $host;
    private $usuario;
    private $clave;
    private $db;
    private $puerto;

    public function __construct(){

        $this->host = $_ENV['DB_HOST'] ?? '127.0.0.1';
        $this->usuario = $_ENV['DB_USER'] ?? 'root';
        $this->clave = $_ENV['DB_PASSWORD'] ?? '';
        $this->db = $_ENV['DB_NAME'] ?? 'sistema_flores';
        $this->puerto = $_ENV['DB_PORT'] ?? 3306;
    }

    public function conectar(){

        try {
            $dsn = "mysql:host={$this->host};port={$this->puerto};dbname={$this->db};charset=utf8mb4";

            $conexion = new PDO($dsn, $this->usuario, $this->clave);

            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $conexion;

        } catch (PDOException $e) {
            die("❌ Error conexión: " . $e->getMessage());
        }
    }

    public function desconectar(&$conexion){
        $conexion = null;
    }
}