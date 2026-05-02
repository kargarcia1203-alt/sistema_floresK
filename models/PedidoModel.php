<?php

class PedidoModel
{
    private $db;

    public function __construct($conexion)
    {
        $this->db = $conexion;
    }
  public function getPedidos(): array
    {
        try {
            $sql = "SELECT 
                        p.id_pedido,
                        p.fecha_pedido,
                        COALESCE(e.nombre, 'Sin Estado') AS estado,
                        c.nombre AS cliente
                    FROM pedidos p
                    LEFT JOIN clientes c ON c.id_cliente = p.id_cliente
                    LEFT JOIN estados e ON e.id_estado = p.id_estado
                    ORDER BY p.id_pedido DESC";

            $stmt = $this->db->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }


public function getClientes(): array
{
    try {
        $sql = "SELECT * FROM clientes ORDER BY nombre ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

    /* =========================
       👁 PEDIDO COMPLETO
    ========================== */
    public function getPedidoCompleto(int $id): ?array
    {
        try {
            $stmt = $this->db->prepare("
                SELECT p.*, 
                       c.nombre AS cliente,
                       e.nombre AS estado_nombre,
                       e.codigo AS estado_codigo
                FROM pedidos p
                LEFT JOIN clientes c ON c.id_cliente = p.id_cliente
                LEFT JOIN estados e ON e.id_estado = p.id_estado
                WHERE p.id_pedido = ?
                LIMIT 1
            ");

            $stmt->execute([$id]);
            $pedido = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$pedido) {
                return null;
            }

            // Get detalles del pedido
            $detalles = $this->getDetallePedido($id);
            
            // Calcular total
            $total = 0;
            foreach ($detalles as $detalle) {
                $total += $detalle['subtotal'];
            }

            return [
                'pedido' => $pedido,
                'detalle' => $detalles,
                'total' => $total
            ];
        } catch (PDOException $e) {
            return null;
        }
    }

    /* =========================
       💾 CREAR PEDIDO
    ========================== */
    public function crearPedido(int $id_cliente, int $id_usuario_creador): int
    {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO pedidos (id_cliente, id_usuario_creador, id_estado)
                VALUES (?, ?, ?)
            ");

            $stmt->execute([$id_cliente, $id_usuario_creador, 1]);
            $idPedido = (int)$this->db->lastInsertId();

            // Create seguimiento with pending state
            $stmt = $this->db->prepare("
                INSERT INTO seguimiento (id_pedido, ubicacion, id_usuario_creador, id_estado)
                VALUES (?, '', ?, ?)
            ");
            $stmt->execute([$idPedido, $id_usuario_creador, 1]);

            return $idPedido;
        } catch (PDOException $e) {
            return 0;
        }
    }

    public function getPedido(int $id): ?array
    {
        try {
            $stmt = $this->db->prepare("SELECT 
                        p.*, 
                        c.nombre AS cliente,
                        e.nombre AS estado_nombre,
                        e.codigo AS estado_codigo
                    FROM pedidos p
                    LEFT JOIN clientes c ON c.id_cliente = p.id_cliente
                    LEFT JOIN estados e ON e.id_estado = p.id_estado
                    WHERE p.id_pedido = ?
                    LIMIT 1");

            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (PDOException $e) {
            return null;
        }
    }

    /* 🔄 ACTUALIZAR PEDIDO
    ========================== */
    public function actualizarPedido(int $id_pedido, array $datos): bool
    {
        try {
            $sql = "UPDATE pedidos 
                    SET id_cliente = ?
                    WHERE id_pedido = ?";

            $stmt = $this->db->prepare($sql);

            return $stmt->execute([
                $datos['id_cliente'] ?? 0,
                $id_pedido
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function eliminarPedido(int $id_pedido): bool
    {
        try {
            $stmt = $this->db->prepare("DELETE FROM pedidos WHERE id_pedido = ?");
            return $stmt->execute([$id_pedido]);
        } catch (PDOException $e) {
            return false;
        }
    }

    /* =========================
       🔄 CAMBIAR ESTADO
    ========================== */
    public function cambiarEstado(int $id, string $estado): bool
    {
        try {
            // Use the estado code directly (P, EP, ET, E, C)
            $codigo = $estado;

            // Get id_estado from estados table
            $stmt = $this->db->prepare("SELECT id_estado FROM estados WHERE codigo = ? LIMIT 1");
            $stmt->execute([$codigo]);
            $idEstado = $stmt->fetchColumn();

            if (!$idEstado) {
                return false;
            }

            // Update pedido and seguimiento state
            $stmt = $this->db->prepare("UPDATE pedidos SET id_estado = ? WHERE id_pedido = ?");
            $stmt->execute([$idEstado, $id]);

            $stmt = $this->db->prepare("UPDATE seguimiento SET id_estado = ? WHERE id_pedido = ?");
            $stmt->execute([$idEstado, $id]);

            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    /* =========================
       ➕ AGREGAR PRODUCTO AL PEDIDO
    ========================== */
    public function agregarProducto(int $id_pedido, int $id_tipo, int $cantidad, float $precio): bool
    {
        try {
            $subtotal = $cantidad * $precio;

            $sql = "INSERT INTO detalle_pedido 
                    (id_pedido, id_tipo, cantidad, precio, subtotal, id_usuario_creador)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = $this->db->prepare($sql);

            return $stmt->execute([
                $id_pedido,
                $id_tipo,
                $cantidad,
                $precio,
                $subtotal,
                $_SESSION['user']['id'] ?? null
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    /* =========================
       📋 OBTENER DETALLES DEL PEDIDO
    ========================== */
    public function getDetallePedido(int $id_pedido): array
    {
        try {
            $sql = "SELECT 
                        dp.*,
                        ta.nombre,
                        ta.descripcion
                    FROM detalle_pedido dp
                    INNER JOIN tipo_arreglos ta ON dp.id_tipo = ta.id_tipo
                    WHERE dp.id_pedido = ? AND dp.estado = 1
                    ORDER BY dp.id_detalle ASC";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id_pedido]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    /* =========================
       🗑 ELIMINAR DETALLE
    ========================== */
    public function eliminarDetallePedido(int $id_detalle): bool
    {
        try {
            $sql = "UPDATE detalle_pedido 
                    SET estado = 0 
                    WHERE id_detalle = ?";

            $stmt = $this->db->prepare($sql);

            return $stmt->execute([$id_detalle]);
        } catch (PDOException $e) {
            return false;
        }
    }
}