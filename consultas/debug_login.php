<?php
require_once __DIR__ . '/config/env.php';
require_once __DIR__ . '/models/Conexion.php';
require_once __DIR__ . '/models/AuthModel.php';

try {
    $conexion = (new Conexion())->conectar();
    $authModel = new AuthModel($conexion);
    
    $username = 'karla360';
    $password = 'admin';
    
    echo "<h2>🔍 Debug de Login</h2>";
    echo "<hr>";
    
    // 1. Buscar usuario en BD
    echo "<h3>1. Buscando usuario: <strong>$username</strong></h3>";
    $usuario = $authModel->getUsuarioPorUsername($username);
    
    if ($usuario) {
        echo "✅ Usuario encontrado en BD<br>";
        echo "<pre>";
        print_r($usuario);
        echo "</pre>";
        
        // 2. Verificar contraseña
        echo "<h3>2. Verificando contraseña: <strong>$password</strong></h3>";
        $resultado = password_verify($password, $usuario['clave']);
        
        if ($resultado) {
            echo "✅ Contraseña correcta<br>";
            echo "El login debería funcionar correctamente.";
        } else {
            echo "❌ Contraseña incorrecta<br>";
            echo "Hash guardado: " . $usuario['clave'] . "<br>";
            echo "Resultado de verificación: " . var_export($resultado, true);
        }
    } else {
        echo "❌ Usuario NO encontrado en BD<br>";
        echo "Necesitas ejecutar: <a href='create_test_user.php'>create_test_user.php</a>";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
