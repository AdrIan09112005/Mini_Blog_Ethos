<?php
// Archivo para crear la base de datos SQLite manualmente
// Ejecutar una sola vez: http://localhost/etica-viva/setup.php

require_once 'inc/database.php';

echo "<h1>🔧 Configurando base de datos SQLite...</h1>";

try {
    $db = Database::getInstance();
    echo "<p style='color: green;'>✅ Base de datos SQLite creada exitosamente en: " . DB_PATH . "</p>";
    
    // Verificar tablas
    $tables = ['visits', 'comments', 'activities', 'settings'];
    foreach ($tables as $table) {
        $result = $db->getConnection()->query("SELECT name FROM sqlite_master WHERE type='table' AND name='$table'");
        if ($result->fetchArray()) {
            echo "<p>✅ Tabla '<strong>$table</strong>' creada correctamente</p>";
        }
    }
    
    echo "<hr>";
    echo "<p><strong>📊 Total visitas inicial:</strong> " . $db->getTotalVisits() . "</p>";
    echo "<p><a href='index.php' class='btn'>🚀 Ir al blog →</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>