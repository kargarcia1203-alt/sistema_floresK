<?php

class ClienteModel
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    // 📋 LISTAR CLIENTES
    public function getClientes(): array
    {
        $sql = "SELECT 
                    id_cliente,
                    nombre,
                    telefono,
                    correo,
                    estado,
                    id_usuario_creador,
                    created_at
                FROM clientes
                ORDER BY nombre ASC";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 👁 OBTENER UNO
    public function getCliente($id): ?array
    {
        $sql = "SELECT * FROM clientes WHERE id_cliente = ? LIMIT 1";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // 💾 CREAR CLIENTE
    public function crearCliente(array $datos): bool
    {
        $sql = "INSERT INTO clientes 
                (nombre, telefono, correo, estado, id_usuario_creador)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute([
            $datos['nombre'] ?? '',
            $datos['telefono'] ?? '',
            $datos['correo'] ?? '',
            $datos['estado'] ?? 1,
            $datos['id_usuario_creador'] ?? null
        ]);
    }

    // 🔄 ACTUALIZAR CLIENTE
    public function actualizarCliente(array $datos, int $id): bool
    {
        $sql = "UPDATE clientes 
                SET nombre = ?,
                    telefono = ?,
                    correo = ?,
                    estado = ?
                WHERE id_cliente = ?";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute([
            $datos['nombre'] ?? '',
            $datos['telefono'] ?? '',
            $datos['correo'] ?? '',
            $datos['estado'] ?? 1,
            $id
        ]);
    }

    // 🗑 ELIMINAR (PERMANENTE)
    public function eliminarCliente(int $id): bool
    {
        try {
            $sql = "DELETE FROM clientes WHERE id_cliente = ?";
            $stmt = $this->conexion->prepare($sql);

            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            return false;
        }
    }

    // 🔁 CAMBIAR ESTADO
    public function toggleEstado(int $id): bool
    {
        $sql = "UPDATE clientes 
                SET estado = CASE WHEN estado = 1 OR estado = 'A' THEN 0 ELSE 1 END
                WHERE id_cliente = ?";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute([$id]);
    }
}