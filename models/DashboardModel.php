<?php

class DashboardModel
{
    private PDO $conexion;

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    // 🔥 FUNCIÓN SEGURA PARA CONTAR REGISTROS
    private function contar(string $tabla): int
    {
        // ⚠️ Lista blanca (seguridad contra inyección por nombre de tabla)
        $tablasPermitidas = [
            'usuarios',
            'clientes',
            'ventas',
            'tipo_arreglos'
        ];

        if (!in_array($tabla, $tablasPermitidas, true)) {
            return 0;
        }

        try {
            $sql = "SELECT COUNT(*) AS total FROM `$tabla`";
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute();
            $fila = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return (int) ($fila['total'] ?? 0);
        } catch (Exception $e) {
            return 0;
        }
    }

    // 👤 TOTAL USUARIOS
    public function totalUsuarios(): int
    {
        return $this->contar('usuarios');
    }

    // 👥 TOTAL CLIENTES
    public function totalClientes(): int
    {
        return $this->contar('clientes');
    }

    // 💰 TOTAL VENTAS
    public function totalVentas(): int
    {
        return $this->contar('ventas');
    }

    // 🌸 TOTAL PRODUCTOS
    public function totalProductos(): int
    {
        return $this->contar('tipo_arreglos');
    }

    // 📦 PEDIDOS RECIENTES
    public function pedidosRecientes(int $limite = 5): array
    {
        try {
            $sql = "SELECT 
                        p.id_pedido,
                        p.fecha_pedido,
                        c.nombre AS cliente,
                        COALESCE(ta.descripcion, 'Sin productos') AS descripcion,
                        COALESCE(dp.precio, ta.precio_base, 0) AS precio
                    FROM pedidos p
                    LEFT JOIN clientes c ON p.id_cliente = c.id_cliente
                    LEFT JOIN detalle_pedido dp ON p.id_pedido = dp.id_pedido AND dp.estado = 1
                    LEFT JOIN tipo_arreglos ta ON dp.id_tipo = ta.id_tipo
                    ORDER BY p.fecha_pedido DESC, p.id_pedido DESC
                    LIMIT ?";

            $stmt = $this->conexion->prepare($sql);
            $stmt->execute([$limite]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }
}