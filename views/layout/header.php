<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['user'])) {
    header('Location: index.php?action=login');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Florería</title>

    <!-- Normalize + Bootstrap -->
    <link rel="stylesheet" href="assets/css/normalize.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>SISTEMA</h2>
    <a href="index.php?action=dashboard">🏠 Dashboard</a>
    <a href="index.php?action=usuarios">👤 Usuarios</a>
    <a href="index.php?action=clientes">👥 Clientes</a>
    <a href="index.php?action=pedidos">📦 Pedidos</a>
    <a href="index.php?action=ventas">💰 Ventas</a>
    <a href="index.php?action=tipo_arreglos">🌸 Tipos de Arreglos</a>
    <a href="index.php?action=direccion">📍 Direcciones</a>
    <a href="index.php?action=seguimiento">📊 Seguimiento</a>
</div>

<!-- CONTENEDOR PRINCIPAL -->
<div class="main">
    <div class="page-actions">
        <a class="btn panel-btn" href="index.php">🏠 Volver al Panel</a>
    </div>