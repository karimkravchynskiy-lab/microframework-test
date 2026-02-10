<?php
// index.php

$databaseUrl = getenv('DATABASE_URL');

if ($databaseUrl) {
    // Parsear la URL que nos da Railway
    $dbConfig = parse_url($databaseUrl);
    
    try {
        $dsn = "pgsql:host=" . $dbConfig['host'] . ";port=" . $dbConfig['port'] . ";dbname=" . ltrim($dbConfig['path'], '/');
        $user = $dbConfig['user'];
        $password = $dbConfig['pass'];
        
        // Intentar conectar
        $pdo = new PDO($dsn, $user, $password);
        
        echo "<h1>Estado del Sistema: ONLINE</h1>";
        echo "<p style='color:green'>Conexión a Base de Datos: <strong>EXITOSA</strong></p>";
        echo "<p>Hora del servidor: " . date('Y-m-d H:i:s') . "</p>";
        
        // Imprimir para los logs del sistema (evidencia para captura 1)
        error_log("Railway Tarea: Conexión a DB establecida correctamente.");
        
    } catch (PDOException $e) {
        echo "<h1>Error de Conexión</h1>";
        echo "<p style='color:red'>" . $e->getMessage() . "</p>";
        error_log("Railway Tarea: Error conectando a DB - " . $e->getMessage());
    }
} else {
    echo "<h1>Falta configuración</h1>";
    echo "<p>No se encontró la variable DATABASE_URL.</p>";
}
?>