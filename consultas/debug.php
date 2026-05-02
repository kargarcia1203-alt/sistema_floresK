<?php
// ==============================
// DEBUG: Verifica el estado de sesión
// ==============================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

echo "<h1>🔍 DEBUG - Estado de Sesión</h1>";
echo "<hr>";

echo "<h2>Información de Sesión:</h2>";
echo "<pre>";
var_dump($_SESSION);
echo "</pre>";

echo "<h2>Información del Servidor:</h2>";
echo "<p>Action: " . htmlspecialchars($_GET['action'] ?? 'login') . "</p>";
echo "<p>Método HTTP: " . $_SERVER['REQUEST_METHOD'] . "</p>";
echo "<p>Session ID: " . session_id() . "</p>";
echo "<p>Session Status: " . (session_status() === PHP_SESSION_NONE ? "NONE" : (session_status() === PHP_SESSION_ACTIVE ? "ACTIVE" : "DISABLED")) . "</p>";

echo "<h2>Cookies:</h2>";
echo "<pre>";
var_dump($_COOKIE);
echo "</pre>";

echo "<h2>Variables de Entorno:</h2>";
echo "<pre>";
var_dump($_ENV);
echo "</pre>";

echo "<hr>";
echo "<p><a href='index.php?action=login'>← Ir a Login</a></p>";
echo "<p><a href='index.php?action=dashboard'>← Ir a Dashboard</a></p>";
?>
