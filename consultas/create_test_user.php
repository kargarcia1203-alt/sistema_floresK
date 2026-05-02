<?php
require_once __DIR__ . '/config/env.php';
require_once __DIR__ . '/models/Conexion.php';

try {
    $conexion = (new Conexion())->conectar();
    
    // Usuario a crear
    $username = 'karla360';
    $password = 'admin';
    $passwordHash = password_hash($password, PASSWORD_BCRYPT);
    
    // Insertar usuario
    $sql = "INSERT INTO usuarios (codigo, nombre, username, clave, id_rol, estado) 
            VALUES (:codigo, :nombre, :username, :clave, :id_rol, :estado)";
    
    $stmt = $conexion->prepare($sql);
    $stmt->bindValue(':codigo', 'KARLA001', PDO::PARAM_STR);
    $stmt->bindValue(':nombre', 'Karla', PDO::PARAM_STR);
    $stmt->bindValue(':username', $username, PDO::PARAM_STR);
    $stmt->bindValue(':clave', $passwordHash, PDO::PARAM_STR);
    $stmt->bindValue(':id_rol', 1, PDO::PARAM_INT);
    $stmt->bindValue(':estado', 1, PDO::PARAM_INT);
    
    if ($stmt->execute()) {
        echo "✅ Usuario creado correctamente<br>";
        echo "Usuario: <strong>$username</strong><br>";
        echo "Contraseña: <strong>$password</strong><br>";
        echo "Hash: $passwordHash<br><br>";
        echo "<a href='index.php?action=login'>Ir a Login</a>";
    } else {
        echo "❌ Error al crear usuario";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
