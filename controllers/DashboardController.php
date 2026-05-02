<?php

require_once __DIR__ . '/../models/Conexion.php';
require_once __DIR__ . '/../models/DashboardModel.php';

class DashboardController
{
    private $modelo;

    public function __construct()
    {
        //  conexión a BD
        $conexion = (new Conexion())->conectar();
        $this->modelo = new DashboardModel($conexion);
    }

    // 📊 DASHBOARD PRINCIPAL
    public function index(): void
    {
        // 📈 obtener datos del modelo
        $data = [
            'totalUsuarios'  => $this->modelo->totalUsuarios(),
            'totalClientes'  => $this->modelo->totalClientes(),
            'totalVentas'    => $this->modelo->totalVentas(),
            'totalProductos' => $this->modelo->totalProductos(),
            'pedidos'        => $this->modelo->pedidosRecientes(5)
        ];

        // 📄 vista
        $view = __DIR__ . '/../views/dashboard/index.php';

        if (!file_exists($view)) {
            die("❌ No existe la vista: " . $view);
        }

        // 📦 enviar datos
        extract($data);

        include $view;
    }
}