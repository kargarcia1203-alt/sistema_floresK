<?php

class AuthModel
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    // 👤 OBTENER USUARIO POR USERNAME
    public function getUsuarioPorUsername($username)
    {
        try {
            $sql = "SELECT 
                        id_usuario,
                        codigo,
                        nombre,
                        username,
                        clave,
                        id_rol,
                        estado
                    FROM usuarios 
                    WHERE username = :username 
                    LIMIT 1";

            $stmt = $this->conexion->prepare($sql);

            if (!$stmt) {
                throw new Exception("Error al preparar la consulta SQL");
            }

            $stmt->bindValue(':username', $username, PDO::PARAM_STR);
            $stmt->execute();

            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            return $usuario ?: null;

        } catch (Exception $e) {
            error_log("AuthModel Error: " . $e->getMessage());
            return null;
        }
    }
}