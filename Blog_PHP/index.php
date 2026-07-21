<?php
require_once 'inc/config.php';
require_once 'inc/functions.php';

// Router simple
$current_page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Páginas permitidas
$allowed_pages = [
    'home', 'carta-tierra', 'tipo-ciudadano',
    'dialogo-etica', 'empatia', 'etica-planetaria', 'conclusiones'
];

if (!in_array($current_page, $allowed_pages)) {
    $current_page = 'home';
}

// Procesar comentarios si es POST
$comment_success = processComment();

// Actualizar contador de visitas
$total_visits = updateVisitCounter($current_page);

// Cargar vista
// Cada vista incluye su propio header.php y footer.php via require_once __DIR__ . '/layout/header.php'
$view_file = "views/{$current_page}.php";
if (file_exists($view_file)) {
    include $view_file;
}
?>