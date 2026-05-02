<?php
require_once __DIR__ . '/config/env.php';
require_once __DIR__ . '/models/Conexion.php';

try {
    $conexion = (new Conexion())->conectar();
    
    $username = 'karla360';
    $password = 'admin';
    $passwordHash = password_hash($password, PASSWORD_BCRYPT);
    
    // Actualizar usuario con contraseña hasheada
    $sql = "UPDATE usuarios SET clave = :clave WHERE username = :username";
    
    $stmt = $conexion->prepare($sql);
    $stmt->bindValue(':clave', $passwordHash, PDO::PARAM_STR);
    $stmt->bindValue(':username', $username, PDO::PARAM_STR);
    
    if ($stmt->execute()) {
        echo "✅ Contraseña actualizada correctamente<br>";
        echo "Usuario: <strong>$username</strong><br>";
        echo "Contraseña: <strong>$password</strong><br>";
        echo "Hash: $passwordHash<br><br>";
        echo "<a href='index.php?action=login'>Ir a Login</a>";
    } else {
        echo "❌ Error al actualizar contraseña";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
