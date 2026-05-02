<?php

class UsuarioModel
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    // 📋 LISTAR
    public function getUsuarios(): array
    {
        $sql = "SELECT u.*, r.nombre AS rol
                FROM usuarios u
                LEFT JOIN roles r ON u.id_rol = r.id_rol
                ORDER BY u.id_usuario DESC";

        return $this->conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // 👁 UNO
    public function getUsuario($id): ?array
    {
        $sql = "SELECT * FROM usuarios WHERE id_usuario = ?";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // 💾 CREAR
    public function crearUsuario($data): bool
    {
        $sql = "INSERT INTO usuarios 
                (codigo, nombre, username, clave, estado, id_rol)
                VALUES (?, ?, ?, ?, ?, ?)";

        try {
            return $this->conexion->prepare($sql)->execute([
                $data['codigo'],
                $data['nombre'],
                $data['username'],
                $data['clave'],
                $data['estado'],
                $data['id_rol']
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    // 🔄 ACTUALIZAR
    public function actualizarUsuario($id, $data): bool
    {
        // Si no hay nueva clave, no actualizarla
        if (empty($data['clave'])) {
            $sql = "UPDATE usuarios 
                    SET codigo=?, nombre=?, username=?, estado=?, id_rol=?
                    WHERE id_usuario=?";

            return $this->conexion->prepare($sql)->execute([
                $data['codigo'],
                $data['nombre'],
                $data['username'],
                $data['estado'],
                $data['id_rol'],
                $id
            ]);
        } else {
            // Si hay nueva clave, actualizarla
            $sql = "UPDATE usuarios 
                    SET codigo=?, nombre=?, username=?, clave=?, estado=?, id_rol=?
                    WHERE id_usuario=?";

            return $this->conexion->prepare($sql)->execute([
                $data['codigo'],
                $data['nombre'],
                $data['username'],
                $data['clave'],
                $data['estado'],
                $data['id_rol'],
                $id
            ]);
        }
    }

    // 🗑 ELIMINAR (LOGICO)
    public function eliminarUsuario($id): bool
    {
        $sql = "UPDATE usuarios SET estado = 2 WHERE id_usuario = ?";
        return $this->conexion->prepare($sql)->execute([$id]);
    }

    // 🔵 CAMBIAR ESTADO
    public function toggleEstado($id): bool
    {
        $sql = "UPDATE usuarios 
                SET estado = CASE WHEN estado = 1 OR estado = 'A' THEN 0 ELSE 1 END
                WHERE id_usuario = ?";

        return $this->conexion->prepare($sql)->execute([$id]);
    }
}