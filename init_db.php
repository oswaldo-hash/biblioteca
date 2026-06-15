<?php
$host = 'localhost';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Leer el archivo SQL
    $sql = file_get_contents(__DIR__ . '/config/schema.sql');
    
    // Ejecutar multiples statements
    $pdo->exec($sql);
    
    echo "Base de datos 'biblioteca_upem' inicializada correctamente.\n";
} catch (PDOException $e) {
    echo "Error al inicializar la BD: " . $e->getMessage() . "\n";
}
