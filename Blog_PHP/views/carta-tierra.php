<?php
$page_title = 'Carta Tierra';
require_once __DIR__ . '/layout/header.php';
?>

<main class="page-content">

  <section class="page-hero page-hero--green">
    <div class="page-hero__bg-leaf" aria-hidden="true"></div>
    <div class="page-hero__inner">
      <span class="page-hero__eyebrow">Módulo 1</span>
      <h1 class="page-hero__title">🌍 Carta de la Tierra</h1>
      <p class="page-hero__subtitle">"Nuestra casa común"</p>
    </div>
  </section>

  <div class="content-container">

    <div class="content-card animate-fadeup">
      <div class="content-card__header content-card__header--green">
        <h2>🌍 ¿Qué es la Carta de la Tierra?</h2>
      </div>
      <div class="content-card__body">
        <p>La Carta de la Tierra es una declaración internacional de principios éticos lanzada en el año 2000 en La Haya. Está estructurada en <strong>16 principios</strong> agrupados en cuatro secciones:</p>
        <div class="principles-grid">
          <div class="principle-item principle-item--green">
            <span class="principle-icon">🌱</span>
            <div><strong>Respeto y cuidado de la vida</strong><p>Reconocer que todos los seres vivos están interconectados.</p></div>
          </div>
          <div class="principle-item principle-item--teal">
            <span class="principle-icon">🌿</span>
            <div><strong>Integridad ecológica</strong><p>Proteger los ecosistemas y la biodiversidad.</p></div>
          </div>
          <div class="principle-item principle-item--blue">
            <span class="principle-icon">⚖️</span>
            <div><strong>Justicia social y económica</strong><p>Erradicar la pobreza y promover la equidad.</p></div>
          </div>
          <div class="principle-item principle-item--purple">
            <span class="principle-icon">🕊️</span>
            <div><strong>Democracia, no violencia y paz</strong><p>Fortalecer instituciones democráticas.</p></div>
          </div>
        </div>
        <p class="source-note">No es un tratado gubernamental, sino una fuente de inspiración para la sostenibilidad. Avalada por organizaciones de más de 200 países, incluyendo la SEMARNAT de México.</p>
        <p><small>Fuente: Carta de la Tierra Internacional (2000); Molina Rubio (2006)</small></p>
      </div>
    </div>

    <div class="content-card animate-fadeup delay-1">
      <div class="content-card__header content-card__header--blue">
        <h2>🎬 Video: La Carta de la Tierra</h2>
      </div>
      <div class="content-card__body">
        <div class="video-wrapper">
          <iframe src="https://www.youtube.com/embed/wjJzcAmf9HU" 
                  title="Carta de la Tierra 2012 TV Spot_Espanol.mov"
                  allowfullscreen loading="lazy"></iframe>
        </div>
      </div>
    </div>

    <div class="content-card animate-fadeup delay-2">
      <div class="content-card__header content-card__header--coral">
        <h2>🎮 Actividad: "Los 16 principios en acción"</h2>
      </div>
      <div class="content-card__body">
        <div class="activity-box">
          <p>📌 <strong>Juego de roles virtual:</strong></p>
          <p>"Imagina que eres el líder de una comunidad. Tu pueblo tiene un río contaminado por una fábrica. ¿Cuál de los 16 principios de la Carta de la Tierra aplicarías primero? Escribe tu respuesta en los comentarios. Luego, lee las respuestas de otros y comenta una."</p>
        </div>
      </div>
    </div>

    <div class="two-col">
      <div class="content-card animate-fadeup delay-1">
        <div class="content-card__header content-card__header--teal">
          <h2>🔗 Enlaces de Interés</h2>
        </div>
        <div class="content-card__body">
          <a href="https://earthcharter.org" target="_blank" rel="noopener" class="btn btn--primary btn--block">
            🌐 Sitio oficial de la Carta de la Tierra
          </a>
          <a href="https://earthcharter.org/read-the-earth-charter/principles/" target="_blank" rel="noopener" class="btn btn--secondary btn--block" style="margin-top:.75rem">
            📖 Los 16 principios en español
          </a>
        </div>
      </div>

      <div class="content-card animate-fadeup delay-2">
        <div class="content-card__header content-card__header--purple">
          <h2>📖 Ejemplo de Aplicación</h2>
        </div>
        <div class="content-card__body">
          <p><strong>San Cristóbal de Las Casas, Chiapas:</strong></p>
          <p>El ayuntamiento firmó un aval de la Carta de la Tierra para utilizarla como marco ético en el desarrollo de políticas públicas ambientales y educativas.</p>
        </div>
      </div>
    </div>

    <div class="content-card animate-fadeup">
      <div class="content-card__header content-card__header--green">
        <h2>📊 Infografía de los 16 principios</h2>
      </div>
      <div class="content-card__body">
        <div class="placeholder-box">
          🖼️ <strong>Nota:</strong> El estudiante debe crear una infografía con Canva e insertarla aquí.<br>
          <small>Incluye los 4 principios: Respeto, Integridad ecológica, Justicia social, Democracia y paz.</small>
        </div>
      </div>
    </div>

  </div>
</main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>