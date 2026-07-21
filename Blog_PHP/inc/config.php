<?php
// Configuración del blog
define('SITE_NAME', 'Ética Viva: Del Aula al Planeta');
define('SITE_SLOGAN', 'Conocer la ética es el primer paso. Vivirla es el destino.');
define('SITE_URL', 'http://localhost/etica-viva/');

// Colores corporativos
define('COLOR_PRIMARY', '#2E7D32');
define('COLOR_SECONDARY', '#1565C0');
define('COLOR_BG', '#F5F5F5');

// Base de datos SQLite
define('DB_PATH', __DIR__ . '/../database/etica_viva.sqlite');

// Zona horaria
date_default_timezone_set('America/Mexico_City');

// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>