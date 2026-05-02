<?php

$host = "127.0.0.1";
$user = "root";
$password = "";
$db = "sistema_flores";
$port = 3306;

$conn = new mysqli($host, $user, $password, $db, $port);

if ($conn->connect_error) {
    die("❌ ERROR DE CONEXIÓN: " . $conn->connect_error);
}

echo "✅ CONEXIÓN EXITOSA A LA BASE DE DATOS";