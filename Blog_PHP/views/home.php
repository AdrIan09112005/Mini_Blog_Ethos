<?php
$page_title = 'Inicio';
require_once __DIR__ . '/layout/header.php';

$stats = [
  ['icon' => '📚', 'number' => 7,   'label' => 'Módulos completos',  'color' => 'verde'],
  ['icon' => '🌍', 'number' => 16,  'label' => 'Principios éticos',  'color' => 'azul'],
  ['icon' => '👥', 'number' => 3,   'label' => 'Tipos de ciudadano', 'color' => 'purpura'],
  ['icon' => '❤️', 'number' => '∞', 'label' => 'Compromiso ético',   'color' => 'coral'],
];

// ✅ hrefs corregidos: usan ?page= para ser compatibles con el router de index.php
$modules = [
  ['emoji' => '🌍', 'title' => 'Carta Tierra',      'href' => '?page=carta-tierra',      'desc' => 'Los principios que guían una convivencia planetaria justa y sostenible.'],
  ['emoji' => '👥', 'title' => 'Ciudadanía',         'href' => '?page=tipo-ciudadano',    'desc' => 'Comprender los derechos y deberes en la era digital y global.'],
  ['emoji' => '💬', 'title' => 'Diálogo',            'href' => '?page=dialogo-etica',     'desc' => 'El arte de escuchar y comunicarse con respeto y empatía.'],
  ['emoji' => '🤝', 'title' => 'Empatía',            'href' => '?page=empatia',           'desc' => 'Ponerse en el lugar del otro para construir comunidad.'],
  ['emoji' => '✨', 'title' => 'Ética Planetaria',   'href' => '?page=etica-planetaria',  'desc' => 'Valores universales para afrontar los retos del siglo XXI.'],
  ['emoji' => '🎓', 'title' => 'Conclusiones',       'href' => '?page=conclusiones',      'desc' => 'Síntesis del recorrido: del conocimiento a la acción.'],
];
?>

<main>

  <!-- HERO -->
  <section class="hero" aria-label="Bienvenida">
    <div class="hero__inner">
      <div class="animate-fadeup">
        <p class="hero__eyebrow">Del aula al planeta · Conciencia y acción</p>
        <h1 class="hero__title">
          Ética y<br>
          <span>Ciudadanía</span><br>
          Digital
        </h1>
        <p class="hero__desc">
          Un espacio para aprender, reflexionar y actuar<br>
          por un mundo más justo, consciente y sostenible.
        </p>
        <div class="hero__actions">
          <a href="?page=carta-tierra" class="btn btn--primary">🌿 Comenzar viaje</a>
          <a href="#modulos"           class="btn btn--secondary">Explorar temas</a>
        </div>
      </div>
      <div class="hero__visual animate-scalein delay-2">
        <div class="hero__img-placeholder" aria-hidden="true">
          <img src="<?php echo 'img/mundo_personas.png'; ?>" alt="Planeta Tierra flotante" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
        </div>
      </div>
    </div>
  </section>

  <!-- ESTADÍSTICAS -->
  <section class="stats" aria-label="Estadísticas del proyecto">
    <div class="stats__inner">
      <?php foreach ($stats as $i => $stat): ?>
      <div class="stat-card stat-card--<?= htmlspecialchars($stat['color']) ?> delay-<?= $i + 1 ?>">
        <div class="stat-card__icon" aria-hidden="true"><?= $stat['icon'] ?></div>
        <div>
          <div class="stat-card__number"
               <?= is_numeric($stat['number']) ? 'data-count="' . $stat['number'] . '"' : '' ?>>
            <?= htmlspecialchars((string)$stat['number']) ?>
          </div>
          <div class="stat-card__label"><?= htmlspecialchars($stat['label']) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- MÓDULOS -->
  <section class="section section--alt" id="modulos" aria-label="Módulos del curso">
    <div class="section__inner">
      <h2 class="section__heading">Explora los módulos</h2>
      <p class="section__sub">Cada módulo es una puerta hacia una comprensión más profunda del mundo.</p>

      <div class="module-grid">
        <?php foreach ($modules as $mod): ?>
        <article class="module-card" onclick="window.location='<?= htmlspecialchars($mod['href']) ?>'">
          <div class="module-card__emoji" aria-hidden="true"><?= $mod['emoji'] ?></div>
          <h3 class="module-card__title"><?= htmlspecialchars($mod['title']) ?></h3>
          <p class="module-card__desc"><?= htmlspecialchars($mod['desc']) ?></p>
          <a href="<?= htmlspecialchars($mod['href']) ?>" class="module-card__link">
            Explorar →
          </a>
        </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

</main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>