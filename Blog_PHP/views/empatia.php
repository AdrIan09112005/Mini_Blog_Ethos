<?php
$page_title = 'Empatía y Escucha';
require_once __DIR__ . '/layout/header.php';
?>

<main class="page-content">

  <section class="page-hero page-hero--coral">
    <div class="page-hero__bg-leaf" aria-hidden="true"></div>
    <div class="page-hero__inner">
      <span class="page-hero__eyebrow">Módulo 4</span>
      <h1 class="page-hero__title">🤝 Empatía y Escucha</h1>
      <p class="page-hero__subtitle">"Entender al otro sin juzgar"</p>
    </div>
  </section>

  <div class="content-container">

    <div class="two-col">

      <div class="content-card animate-fadeup">
        <div class="content-card__header content-card__header--coral">
          <h2>❤️ ¿Qué es la empatía?</h2>
        </div>
        <div class="content-card__body">
          <p>Según Carl Rogers, citado por Barrado (2020), la empatía es <em>"tratar de entender completamente y como objetivo al otro, sin añadir, quitar o cambiar la información"</em>.</p>
          <div class="distinction-box">
            <div class="distinction-no">
              <strong>❌ No es simpatía</strong>
              <p>Sentir lástima, sino ponerse en el lugar del otro.</p>
            </div>
            <div class="distinction-yes">
              <strong>✅ Es una habilidad</strong>
              <p>La empatía se puede cultivar y fortalecer a lo largo de la vida.</p>
            </div>
          </div>
          <p><small>Fuente: Barrado, M. (2020). <em>Empatía en la educación.</em></small></p>
        </div>
      </div>

      <div class="content-card animate-fadeup delay-1">
        <div class="content-card__header content-card__header--blue">
          <h2>🎬 Video: El poder de la empatía</h2>
        </div>
        <div class="content-card__body">
          <div class="video-wrapper">
            <iframe src="https://www.youtube.com/embed/1Evwgu369Jw"
                    title="Brené Brown - El poder de la empatía"
                    allowfullscreen loading="lazy"></iframe>
          </div>
          <p style="margin-top:1rem;font-size:.9rem;color:#666;">Brené Brown sobre la diferencia entre empatía y simpatía.</p>
        </div>
      </div>

    </div>

    <div class="content-card animate-fadeup delay-2">
      <div class="content-card__header content-card__header--purple">
        <h2>🎮 Actividad: "Cambio de sillas virtual"</h2>
      </div>
      <div class="content-card__body">
        <div class="activity-box">
          <p>📌 <strong>Instrucciones:</strong></p>
          <p>Pide a un familiar o amigo que tenga una opinión diferente a la tuya sobre un tema (política, religión, deportes, etc.). Durante 5 minutos, defiende su postura como si fuera la tuya.</p>
          <p>Después reflexiona: ¿Qué sentiste? ¿Fue difícil? ¿Qué aprendiste? <strong>Comparte tu experiencia en los comentarios.</strong></p>
        </div>
      </div>
    </div>

    <div class="content-card animate-fadeup">
      <div class="content-card__header content-card__header--green">
        <h2>📊 Test de empatía</h2>
      </div>
      <div class="content-card__body">
        <p>Responde con sinceridad (1 = Total desacuerdo, 5 = Total acuerdo):</p>
        <div class="empathy-test">
          <div class="test-item">
            <p>"Cuando alguien me cuenta un problema, me pongo genuinamente en su lugar."</p>
            <div class="rating-emojis">
              <button class="emoji-btn" title="1">😔</button>
              <button class="emoji-btn" title="2">😕</button>
              <button class="emoji-btn" title="3">😐</button>
              <button class="emoji-btn" title="4">🙂</button>
              <button class="emoji-btn" title="5">😄</button>
            </div>
          </div>
          <div class="test-item">
            <p>"Me resulta fácil entender puntos de vista muy diferentes al mío."</p>
            <div class="rating-emojis">
              <button class="emoji-btn" title="1">😔</button>
              <button class="emoji-btn" title="2">😕</button>
              <button class="emoji-btn" title="3">😐</button>
              <button class="emoji-btn" title="4">🙂</button>
              <button class="emoji-btn" title="5">😄</button>
            </div>
          </div>
          <div class="test-item">
            <p>"Escucho sin interrumpir cuando alguien me habla."</p>
            <div class="rating-emojis">
              <button class="emoji-btn" title="1">😔</button>
              <button class="emoji-btn" title="2">😕</button>
              <button class="emoji-btn" title="3">😐</button>
              <button class="emoji-btn" title="4">🙂</button>
              <button class="emoji-btn" title="5">😄</button>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>