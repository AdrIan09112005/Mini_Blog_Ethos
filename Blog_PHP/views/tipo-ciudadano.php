<?php
$page_title = '¿Qué tipo de ciudadano eres?';
require_once __DIR__ . '/layout/header.php';
?>

<main class="page-content">

  <section class="page-hero page-hero--blue">
    <div class="page-hero__bg-leaf" aria-hidden="true"></div>
    <div class="page-hero__inner">
      <span class="page-hero__eyebrow">Módulo 2</span>
      <h1 class="page-hero__title">👥 Tipo de Ciudadano</h1>
      <p class="page-hero__subtitle">"Descubre tu perfil ciudadano"</p>
    </div>
  </section>

  <div class="content-container">

    <div class="content-card animate-fadeup">
      <div class="content-card__header content-card__header--blue">
        <h2>👥 Los tres modelos de ciudadanía</h2>
      </div>
      <div class="content-card__body">
        <p>Según Westheimer y Kahne (citados en Vega, 2015), existen tres modelos de ciudadanía:</p>
        <div class="citizen-grid">
          <div class="citizen-card citizen-card--green">
            <div class="citizen-card__icon">✅</div>
            <h3>Ciudadano Responsable</h3>
            <p>Dona tiempo y recursos, respeta leyes y paga impuestos. Actúa individualmente para ayudar.</p>
            <div class="citizen-card__example"><strong>Ejemplo:</strong> Donar alimentos, reciclar en casa.</div>
          </div>
          <div class="citizen-card citizen-card--blue">
            <div class="citizen-card__icon">🤝</div>
            <h3>Ciudadano Participativo</h3>
            <p>Organiza redes comunitarias y asociaciones cívicas. Trabaja colectivamente.</p>
            <div class="citizen-card__example"><strong>Ejemplo:</strong> Brigadas de limpieza, comités vecinales.</div>
          </div>
          <div class="citizen-card citizen-card--coral">
            <div class="citizen-card__icon">⚖️</div>
            <h3>Ciudadano Orientado a la Justicia</h3>
            <p>Examina causas estructurales y promueve cambios en leyes y políticas.</p>
            <div class="citizen-card__example"><strong>Ejemplo:</strong> Exigir presupuestos participativos, reformas legales.</div>
          </div>
        </div>
      </div>
    </div>

    <div class="content-card animate-fadeup delay-1">
      <div class="content-card__header content-card__header--purple">
        <h2>🎮 Actividad: ¿Cuál es tu tipo de ciudadano?</h2>
      </div>
      <div class="content-card__body">
        <div class="activity-box">
          <p>📌 <strong>Reflexión personal:</strong></p>
          <p>Lee las tres descripciones anteriores. ¿Con cuál te identificas más en este momento de tu vida? ¿Cuál quisieras ser en el futuro? Escribe tu reflexión en los comentarios y explica por qué.</p>
        </div>
        <div class="rating-widget">
          <p><strong>Votación rápida: ¿Con cuál te identificas?</strong></p>
          <div class="rating-options">
            <button class="rating-btn">✅ Responsable</button>
            <button class="rating-btn">🤝 Participativo</button>
            <button class="rating-btn">⚖️ Orientado a la Justicia</button>
          </div>
        </div>
      </div>
    </div>

    <div class="content-card animate-fadeup delay-2">
      <div class="content-card__header content-card__header--teal">
        <h2>📚 Fuentes y recursos</h2>
      </div>
      <div class="content-card__body">
        <p>Westheimer, J. y Kahne, J. (2004). <em>What Kind of Citizen? The Politics of Educating for Democracy.</em> American Educational Research Journal.</p>
        <p>Vega, R. (2015). <em>Ciudadanía y educación cívica en el siglo XXI.</em> Revista Latinoamericana de Educación.</p>
      </div>
    </div>

  </div>
</main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>