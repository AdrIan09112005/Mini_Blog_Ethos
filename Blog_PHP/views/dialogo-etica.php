<?php
$page_title = 'Diálogo Ético';
require_once __DIR__ . '/layout/header.php';
?>

<main class="page-content">

  <section class="page-hero page-hero--teal">
    <div class="page-hero__bg-leaf" aria-hidden="true"></div>
    <div class="page-hero__inner">
      <span class="page-hero__eyebrow">Módulo 3</span>
      <h1 class="page-hero__title">💬 Diálogo Ético</h1>
      <p class="page-hero__subtitle">"El arte de escuchar y llegar a acuerdos"</p>
    </div>
  </section>

  <div class="content-container">

    <div class="content-card animate-fadeup">
      <div class="content-card__header content-card__header--teal">
        <h2>💬 ¿Qué es el diálogo ético?</h2>
      </div>
      <div class="content-card__body">
        <p>El diálogo ético es una forma de comunicación donde los participantes buscan la verdad y el bien común por encima de ganar un debate. Se basa en el respeto, la escucha activa y la disposición a cambiar de opinión ante mejores argumentos.</p>
        <div class="principles-grid">
          <div class="principle-item principle-item--teal">
            <span class="principle-icon">👂</span>
            <div><strong>Escucha activa</strong><p>Atender genuinamente al otro sin interrumpir.</p></div>
          </div>
          <div class="principle-item principle-item--blue">
            <span class="principle-icon">🤔</span>
            <div><strong>Apertura mental</strong><p>Disposición a cambiar de opinión con buenos argumentos.</p></div>
          </div>
          <div class="principle-item principle-item--green">
            <span class="principle-icon">🎯</span>
            <div><strong>Búsqueda del bien común</strong><p>El objetivo es llegar a acuerdos justos para todos.</p></div>
          </div>
          <div class="principle-item principle-item--purple">
            <span class="principle-icon">🤝</span>
            <div><strong>Respeto mutuo</strong><p>Tratar al otro como igual, aunque no estemos de acuerdo.</p></div>
          </div>
        </div>
      </div>
    </div>

    <div class="content-card animate-fadeup delay-1">
      <div class="content-card__header content-card__header--blue">
        <h2>🎬 Video: El poder del diálogo</h2>
      </div>
      <div class="content-card__body">
        <div class="video-wrapper">
          <iframe src="https://www.youtube.com/embed/7_Fk6R4fjS0" 
                  title="EL MÉTODO SOCRÁTICO (La Dialéctica) - El PODER del DIÁLOGO para acercarse a la VERDAD [Parte I]"
                  allowfullscreen loading="lazy"></iframe>
        </div>
      </div>
    </div>

    <div class="content-card animate-fadeup delay-2">
      <div class="content-card__header content-card__header--coral">
        <h2>🎮 Actividad: Foro de diálogo</h2>
      </div>
      <div class="content-card__body">
        <div class="activity-box">
          <p>📌 <strong>Dilema ético:</strong></p>
          <p>"Una empresa quiere construir una fábrica en tu comunidad. Traerá empleos pero también contaminación. ¿Cómo abordarías este conflicto usando el diálogo ético? ¿Qué valores priorizarías?"</p>
          <p>Comparte tu postura y responde al menos a un compañero con argumentos respetuosos.</p>
        </div>
      </div>
    </div>

    <div class="content-card animate-fadeup">
      <div class="content-card__header content-card__header--green">
        <h2>📚 El diálogo ético no es solo hablar, es un método</h2>
      </div>
      <div class="content-card__body">
        <p>La ética del diálogo enseña que escuchar al otro no es debilidad, sino la única vía para acuerdos duraderos. Habermas propone que en un diálogo genuino, solo deben valer los mejores argumentos, no el poder ni la posición social.</p>
        <p><small>Fuente: Habermas, J. (1990). <em>Teoría de la acción comunicativa.</em></small></p>
      </div>
    </div>

  </div>
</main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>