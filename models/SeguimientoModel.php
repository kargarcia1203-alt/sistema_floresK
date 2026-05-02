<?php

class SeguimientoModel
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;

        // 🔥 IMPORTANTE: para ver errores reales
        $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    // 📋 LISTAR
    public function getSeguimientos(): array
    {
        try {
            $sql = "SELECT 
                        s.id_seguimiento,
                        s.id_pedido,
                        COALESCE(e.nombre, 'Sin Estado') AS estado,
                        s.created_at AS fecha,
                        s.ubicacion,
                        COALESCE(e.nombre, 'Sin Estado') AS estado_pedido
                    FROM seguimiento s
                    INNER JOIN pedidos p ON s.id_pedido = p.id_pedido
                    LEFT JOIN estados e ON e.id_estado = s.id_estado
                    ORDER BY s.id_seguimiento DESC";

            $stmt = $this->conexion->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error getSeguimientos: " . $e->getMessage());
        }
    }

    // 👁 UNO
    public function getSeguimiento(int $id): ?array
    {
        try {
            $sql = "SELECT s.*, COALESCE(e.nombre, 'Sin Estado') AS estado, e.codigo AS estado_codigo, s.created_at AS fecha
                    FROM seguimiento s
                    LEFT JOIN estados e ON e.id_estado = s.id_estado
                    WHERE s.id_seguimiento = ? LIMIT 1";
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute([$id]);

            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (PDOException $e) {
            die("Error getSeguimiento: " . $e->getMessage());
        }
    }

    // 💾 CREAR
    public function crear(array $datos): bool
    {
        try {
            $sql = "INSERT INTO seguimiento
                    (id_pedido, ubicacion, id_usuario_creador, id_estado)
                    VALUES (?, ?, ?, ?)";

            $stmt = $this->conexion->prepare($sql);

            $stmt->execute([
                $datos['id_pedido'],
                $datos['ubicacion'] ?? '',
                $datos['creado_por'] ?? null,
                1
            ]);

            return true;

        } catch (PDOException $e) {
            die("Error crear seguimiento: " . $e->getMessage());
        }
    }

    // 🔄 ACTUALIZAR
    public function actualizar(array $datos, int $id): bool
    {
        try {
            // If estado is provided, update seguimiento and sync pedido state
            if (isset($datos['estado']) && !empty($datos['estado'])) {
                $stmt = $this->conexion->prepare("SELECT id_estado FROM estados WHERE codigo = ? LIMIT 1");
                $stmt->execute([$datos['estado']]);
                $idEstado = $stmt->fetchColumn();

                if ($idEstado) {
                    $stmt = $this->conexion->prepare("UPDATE seguimiento SET id_estado = ? WHERE id_seguimiento = ?");
                    $stmt->execute([$idEstado, $id]);

                    $stmt = $this->conexion->prepare("UPDATE pedidos SET id_estado = ? WHERE id_pedido = (SELECT id_pedido FROM seguimiento WHERE id_seguimiento = ?)");
                    $stmt->execute([$idEstado, $id]);
                }
            }

            // If ubicacion is provided, update seguimiento
            if (isset($datos['ubicacion'])) {
                $sql = "UPDATE seguimiento SET ubicacion = ?";
                $params = [$datos['ubicacion']];

                // If id_pedido is provided, update it too
                if (isset($datos['id_pedido']) && !empty($datos['id_pedido'])) {
                    $sql .= ", id_pedido = ?";
                    $params[] = $datos['id_pedido'];
                }

                $sql .= " WHERE id_seguimiento = ?";
                $params[] = $id;

                $stmt = $this->conexion->prepare($sql);
                $stmt->execute($params);
            }

            return true;

        } catch (PDOException $e) {
            die("Error actualizar seguimiento: " . $e->getMessage());
        }
    }

    // 🗑 ELIMINAR
    public function eliminar(int $id): bool
    {
        try {
            $sql = "DELETE FROM seguimiento WHERE id_seguimiento = ?";
            $stmt = $this->conexion->prepare($sql);

            return $stmt->execute([$id]);

        } catch (PDOException $e) {
            die("Error eliminar seguimiento: " . $e->getMessage());
        }
    }

    // 📦 PEDIDOS
    public function getPedidos(): array
    {
        try {
            $sql = "SELECT id_pedido FROM pedidos ORDER BY id_pedido DESC";
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
}