<?php

class DireccionModel
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
        $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    // 📋 LISTAR DIRECCIONES DE ENTREGA
    public function getDirecciones(): array
    {
        try {
            $sql = "SELECT 
                        d.id_direccion,
                        d.id_pedido,
                        d.direccion,
                        d.referencia,
                        d.estado,
                        d.id_usuario_creador,
                        d.created_at,
                        p.id_cliente
                    FROM direccion_entrega d
                    LEFT JOIN pedidos p ON d.id_pedido = p.id_pedido
                    ORDER BY d.id_direccion DESC";

            $stmt = $this->conexion->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error getDirecciones: " . $e->getMessage());
        }
    }

    // 👁 OBTENER UNA DIRECCIÓN
    public function getDireccion(int $id): ?array
    {
        try {
            $sql = "SELECT * FROM direccion_entrega WHERE id_direccion = ? LIMIT 1";
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute([$id]);

            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (PDOException $e) {
            die("Error getDireccion: " . $e->getMessage());
        }
    }

    // 💾 CREAR DIRECCIÓN DE ENTREGA
    public function crear(array $datos): bool
    {
        try {
            $sql = "INSERT INTO direccion_entrega
                    (id_pedido, direccion, referencia, estado, id_usuario_creador)
                    VALUES (?, ?, ?, ?, ?)";

            $stmt = $this->conexion->prepare($sql);

            return $stmt->execute([
                $datos['id_pedido'] ?? null,
                $datos['direccion'] ?? '',
                $datos['referencia'] ?? '',
                $datos['estado'] ?? 1,
                $datos['id_usuario_creador'] ?? null
            ]);

        } catch (PDOException $e) {
            die("Error crear dirección: " . $e->getMessage());
        }
    }

    // 🔄 ACTUALIZAR DIRECCIÓN
    public function actualizar(array $datos, int $id): bool
    {
        try {
            $sql = "UPDATE direccion_entrega
                    SET direccion = ?,
                        referencia = ?,
                        estado = ?
                    WHERE id_direccion = ?";

            $stmt = $this->conexion->prepare($sql);

            return $stmt->execute([
                $datos['direccion'] ?? '',
                $datos['referencia'] ?? '',
                $datos['estado'] ?? 1,
                $id
            ]);

        } catch (PDOException $e) {
            die("Error actualizar dirección: " . $e->getMessage());
        }
    }

    // 🗑 ELIMINAR (FÍSICO)
    public function eliminar(int $id): bool
    {
        try {
            $sql = "DELETE FROM direccion_entrega WHERE id_direccion = ?";
            $stmt = $this->conexion->prepare($sql);

            return $stmt->execute([$id]);

        } catch (PDOException $e) {
            die("Error eliminar dirección: " . $e->getMessage());
        }
    }

    public function toggleEstado(int $id): bool
    {
        try {
            $sql = "UPDATE direccion_entrega 
                    SET estado = CASE WHEN estado = 1 THEN 0 ELSE 1 END
                    WHERE id_direccion = ?";
            $stmt = $this->conexion->prepare($sql);

            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            die("Error togglear estado de dirección: " . $e->getMessage());
        }
    }

    // 📦 OBTENER PEDIDOS PARA SELECT
    public function getPedidos(): array
    {
        try {
            $sql = "SELECT 
                        p.id_pedido,
                        p.fecha_pedido,
                        c.nombre AS cliente
                    FROM pedidos p
                    LEFT JOIN clientes c ON p.id_cliente = c.id_cliente
                    ORDER BY p.id_pedido DESC";

            $stmt = $this->conexion->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
}