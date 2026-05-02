<?php

class VentaModel
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    /* =========================
       📋 LISTAR VENTAS
    ========================= */
    public function getVentas(): array
    {
        try {
            $sql = "SELECT 
                        v.id_venta,
                        v.id_pedido,
                        v.total,
                        v.fecha AS fecha,
                        v.estado,
                        v.id_usuario_creador,
                        c.nombre AS cliente
                    FROM ventas v
                    LEFT JOIN pedidos p ON v.id_pedido = p.id_pedido
                    LEFT JOIN clientes c ON p.id_cliente = c.id_cliente
                    ORDER BY v.id_venta DESC";

            $stmt = $this->conexion->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    /* =========================
       💾 CREAR VENTA
    ========================= */
    public function crearVenta(int $id_pedido, ?int $id_usuario = null): int
    {
        try {
            $sql = "INSERT INTO ventas 
                    (id_pedido, id_usuario_creador, total, estado)
                    VALUES (?, ?, 0, 'Activa')";

            $stmt = $this->conexion->prepare($sql);
            $stmt->execute([$id_pedido, $id_usuario ?? $_SESSION['user']['id'] ?? null]);

            return (int)$this->conexion->lastInsertId();
        } catch (PDOException $e) {
            return 0;
        }
    }

    /* =========================
       ➕ AGREGAR DETALLE
    ========================= */
    public function agregarDetalle(int $id_venta, int $id_tipo, int $cantidad, float $precio): bool
    {
        try {
            $subtotal = $cantidad * $precio;

            $sql = "INSERT INTO detalle_venta 
                    (id_venta, id_tipo, cantidad, precio, subtotal)
                    VALUES (?, ?, ?, ?, ?)";

            $stmt = $this->conexion->prepare($sql);

            $ok = $stmt->execute([
                $id_venta,
                $id_tipo,
                $cantidad,
                $precio,
                $subtotal
            ]);

            if ($ok) {
                $this->calcularTotal($id_venta);
            }

            return $ok;
        } catch (PDOException $e) {
            return false;
        }
    }

    /* =========================
       💰 CALCULAR TOTAL
    ========================= */
    public function calcularTotal(int $id_venta): void
    {
        try {
            $sql = "UPDATE ventas 
                    SET total = COALESCE(
                        (SELECT SUM(subtotal) FROM detalle_venta WHERE id_venta = ?),
                        0
                    )
                    WHERE id_venta = ?";

            $stmt = $this->conexion->prepare($sql);
            $stmt->execute([$id_venta, $id_venta]);
        } catch (PDOException $e) {
            // Error silencioso en cálculo de total
        }
    }

    /* =========================
       📦 PEDIDOS PENDIENTES
    ========================= */
    public function getPedidos(): array
    {
        try {
            $sql = "SELECT id_pedido FROM pedidos";

            $stmt = $this->conexion->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            return [];
        }
    }

    public function getClientes(): array
    {
        try {
            $sql = "SELECT id_cliente, nombre FROM clientes ORDER BY nombre ASC";

            $stmt = $this->conexion->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    /* =========================
       🌸 PRODUCTOS ACTIVOS
    ========================= */
    public function getProductos(): array
    {
        try {
            $sql = "SELECT * 
                    FROM tipo_arreglos 
                    WHERE estado = 1";

            $stmt = $this->conexion->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    /* =========================
       👁 DETALLE DE VENTA
    ========================= */
    public function getDetalleVenta(int $id_venta): array
    {
        try {
            $sql = "SELECT 
                        d.*,
                        t.nombre
                    FROM detalle_venta d
                    INNER JOIN tipo_arreglos t ON d.id_tipo = t.id_tipo
                    WHERE d.id_venta = ? AND d.estado = 1";

            $stmt = $this->conexion->prepare($sql);
            $stmt->execute([$id_venta]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    /* =========================
       🗑 ELIMINAR DETALLE
    ========================= */
    public function eliminarDetalle(int $id_detalle): bool
    {
        try {
            $sql = "UPDATE detalle_venta 
                    SET estado = 0 
                    WHERE id_detalle = ?";

            $stmt = $this->conexion->prepare($sql);

            return $stmt->execute([$id_detalle]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function getVenta(int $id_venta): ?array
    {
        try {
            $sql = "SELECT v.*, p.id_cliente, c.nombre AS cliente
                    FROM ventas v
                    LEFT JOIN pedidos p ON v.id_pedido = p.id_pedido
                    LEFT JOIN clientes c ON p.id_cliente = c.id_cliente
                    WHERE v.id_venta = ? LIMIT 1";

            $stmt = $this->conexion->prepare($sql);
            $stmt->execute([$id_venta]);

            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (PDOException $e) {
            return null;
        }
    }

    public function actualizarVenta(int $id_venta, array $datos): bool
    {
        try {
            $sql = "UPDATE ventas
                    SET id_pedido = ?,
                        total = ?,
                        fecha = ?,
                        estado = ?
                    WHERE id_venta = ?";

            $stmt = $this->conexion->prepare($sql);
            return $stmt->execute([
                $datos['id_pedido'] ?? null,
                $datos['total'] ?? 0,
                $datos['fecha'] ?? null,
                $datos['estado'] ?? 'Activa',
                $id_venta
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function eliminarVenta(int $id_venta): bool
    {
        try {
            $this->conexion->beginTransaction();
            $stmt = $this->conexion->prepare("DELETE FROM detalle_venta WHERE id_venta = ?");
            $stmt->execute([$id_venta]);
            $stmt = $this->conexion->prepare("DELETE FROM ventas WHERE id_venta = ?");
            $result = $stmt->execute([$id_venta]);
            $this->conexion->commit();
            return $result;
        } catch (PDOException $e) {
            $this->conexion->rollBack();
            return false;
        }
    }

    public function cambiarEstadoVenta(int $id_venta, string $estado): bool
    {
        try {
            $stmt = $this->conexion->prepare("UPDATE ventas SET estado = ? WHERE id_venta = ?");
            return $stmt->execute([$estado, $id_venta]);
        } catch (PDOException $e) {
            return false;
        }
    }
}