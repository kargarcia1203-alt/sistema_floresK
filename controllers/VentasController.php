<?php

require_once __DIR__ . '/../models/VentaModel.php';
require_once __DIR__ . '/../models/Conexion.php';

class VentasController
{
    private $modelo;

    public function __construct()
    {
        $conexion = (new Conexion())->conectar();
        $this->modelo = new VentaModel($conexion);
    }

    // 📋 LISTAR VENTAS
    public function index(): void
    {
        $ventas = $this->modelo->getVentas();
        include __DIR__ . '/../views/ventas/listar_ventas.php';
    }

    // ➕ FORM NUEVA VENTA
    public function new(): void
    {
        $pedidos = $this->modelo->getPedidos();
        $productos = $this->modelo->getProductos();

        include __DIR__ . '/../views/ventas/new.php';
    }

    // 💾 CREAR VENTA COMPLETA
  
    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=ventas");
            exit;
        }

        $id_pedido = $_POST['id_pedido'] ?? null;

        if (!$id_pedido) {
            die("❌ Debes seleccionar un pedido");
        }

        $id_venta = $this->modelo->crearVenta($id_pedido);

        if (!$id_venta) {
            die("❌ Error al crear la venta en BD");
        }

        if (!isset($_POST['productos']) || !is_array($_POST['productos'])) {
            die("❌ No hay productos");
        }

        foreach ($_POST['productos'] as $p) {
            $cantidad = (int) ($p['cantidad'] ?? 0);

            if ($cantidad > 0) {
                $this->modelo->agregarDetalle(
                    $id_venta,
                    $p['id_tipo'],
                    $cantidad,
                    $p['precio']
                );
            }
        }

        $this->modelo->calcularTotal($id_venta);

        $_SESSION['success'] = "Venta creada correctamente";

        header("Location: index.php?action=ventas");
        exit;
    }

    public function edit(): void
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header("Location: index.php?action=ventas");
            exit;
        }

        $venta = $this->modelo->getVenta((int)$id);

        if (!$venta) {
            header("Location: index.php?action=ventas");
            exit;
        }

        $clientes = $this->modelo->getClientes();

        include __DIR__ . '/../views/ventas/edit.php';
    }

    public function show(): void
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header("Location: index.php?action=ventas");
            exit;
        }

        $venta = $this->modelo->getVenta((int)$id);

        if (!$venta) {
            header("Location: index.php?action=ventas");
            exit;
        }

        $detalles = $this->modelo->getDetalleVenta((int)$id);

        include __DIR__ . '/../views/detalle_ventas/detalle.php';
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=ventas");
            exit;
        }

        $id = $_POST['id_venta'] ?? null;
        $fecha = $_POST['fecha'] ?? null;
        $total = $_POST['total'] ?? 0;
        $estado = $_POST['estado'] ?? 'Activa';

        if (!$id || !$fecha) {
            header("Location: index.php?action=ventas");
            exit;
        }

        $pedidoId = $this->modelo->getVenta((int)$id)['id_pedido'] ?? null;

        $this->modelo->actualizarVenta((int)$id, [
            'id_pedido' => $pedidoId,
            'total' => $total,
            'fecha' => $fecha,
            'estado' => $estado
        ]);

        $_SESSION['success'] = "Venta actualizada correctamente";

        header("Location: index.php?action=ventas");
        exit;
    }

    public function delete(): void
    {
        $id = $_GET['id'] ?? null;

        if ($id) {
            $this->modelo->eliminarVenta((int)$id);
        }

        $_SESSION['success'] = "Venta eliminada correctamente";

        header("Location: index.php?action=ventas");
        exit;
    }

    public function status(): void
    {
        $id = $_GET['id'] ?? null;
        $estado = $_GET['estado'] ?? null;

        if (!$id || !$estado) {
            header("Location: index.php?action=ventas");
            exit;
        }

        $this->modelo->cambiarEstadoVenta((int)$id, $estado);

        $_SESSION['success'] = "Estado de venta actualizado correctamente";

        header("Location: index.php?action=ventas");
        exit;
    }
}