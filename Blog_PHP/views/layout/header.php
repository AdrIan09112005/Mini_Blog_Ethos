<?php
// Detectar página activa via GET param (compatible con el router de index.php)
$current_page_key = isset($_GET['page']) ? $_GET['page'] : 'home';

function isActive(string $pageKey, string $current): string {
    if ($pageKey === 'home') {
        return ($current === 'home' || $current === '') ? 'active' : '';
    }
    return ($current === $pageKey) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Ética Viva: Del aula al planeta. Conciencia y acción digital.">
  <title><?= htmlspecialchars($page_title ?? 'Inicio') ?> – Ética y Ciudadanía Digital</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;0,9..144,700;1,9..144,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="/assets/css/style.css">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🌿</text></svg>">
</head>
<body>

<header class="navbar">
  <div class="navbar__inner">

    <a href="?page=home" class="navbar__logo" aria-label="Inicio – Ética Viva">
      <div class="navbar__logo-icon">🌿</div>
      <div class="navbar__logo-text">
        <strong>Ética Viva</strong>
        <span>Del aula al planeta</span>
      </div>
    </a>

    <nav class="navbar__nav" id="main-nav" aria-label="Navegación principal">
      <a href="?page=home"             class="navbar__link <?= isActive('home',             $current_page_key) ?>">
        <span class="nav-icon">🏠</span><span class="nav-label">Inicio</span>
      </a>
      <a href="?page=carta-tierra"     class="navbar__link <?= isActive('carta-tierra',     $current_page_key) ?>">
        <span class="nav-icon">🌍</span><span class="nav-label">Carta Tierra</span>
      </a>
      <a href="?page=tipo-ciudadano"   class="navbar__link <?= isActive('tipo-ciudadano',   $current_page_key) ?>">
        <span class="nav-icon">👥</span><span class="nav-label">Ciudadanía</span>
      </a>
      <a href="?page=dialogo-etica"    class="navbar__link <?= isActive('dialogo-etica',    $current_page_key) ?>">
        <span class="nav-icon">💬</span><span class="nav-label">Diálogo</span>
      </a>
      <a href="?page=empatia"          class="navbar__link <?= isActive('empatia',          $current_page_key) ?>">
        <span class="nav-icon">🤝</span><span class="nav-label">Empatía</span>
      </a>
      <a href="?page=etica-planetaria" class="navbar__link <?= isActive('etica-planetaria', $current_page_key) ?>">
        <span class="nav-icon">✨</span><span class="nav-label">Ética Planetaria</span>
      </a>
      <a href="?page=conclusiones"     class="navbar__link <?= isActive('conclusiones',     $current_page_key) ?>">
        <span class="nav-icon">🎓</span><span class="nav-label">Conclusiones</span>
      </a>
    </nav>

    <button class="navbar__toggle" id="nav-toggle" aria-label="Abrir menú" aria-expanded="false" aria-controls="main-nav">
      ☰
    </button>

  </div>
</header>