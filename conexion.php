<?php
if ($_SERVER['HTTP_HOST'] == 'localhost' || $_SERVER['HTTP_HOST'] == '127.0.0.1' || strpos($_SERVER['HTTP_HOST'], 'localhost:') === 0) {
    // Credenciales para tu entorno local en la Mac
   $host = 'localhost';
$dbname = 'kixhub_db'; 
$username = 'root';
$password = 'Ivansebi7@'; // Escribe aquí la contraseña de tu base de datos local       
} else {
    // Credenciales para el servidor remoto de InfinityFree
    $host = 'sql103.infinityfree.com';
    $dbname = 'if0_43364221_kixhub_db';
    $username = 'if0_43364221';
    $password = 'xOrKX1m0CU';
}

try {
   $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Auto-crear usuario admin de prueba si no existe
    $emailAdmin = 'admin@kixhub.com';
    $stmt = $conexion->prepare("SELECT COUNT(*) FROM usuarios WHERE email = ?");
    $stmt->execute([$emailAdmin]);
    
    if ($stmt->fetchColumn() == 0) {
        $passwordHash = password_hash('123456', PASSWORD_DEFAULT);
        $insertAdmin = $conexion->prepare("INSERT INTO usuarios (email, password) VALUES (?, ?)");
        $insertAdmin->execute([$emailAdmin, $passwordHash]);
    }
} catch (PDOException $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}
?>