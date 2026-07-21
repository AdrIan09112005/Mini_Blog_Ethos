<?php
$page_title = 'Conclusiones y Reflexión';
require_once __DIR__ . '/layout/header.php';
?>

<main class="page-content">

  <section class="page-hero page-hero--green">
    <div class="page-hero__bg-leaf" aria-hidden="true"></div>
    <div class="page-hero__inner">
      <span class="page-hero__eyebrow">Módulo 6 · Final</span>
      <h1 class="page-hero__title">🎓 Conclusiones y Reflexión</h1>
      <p class="page-hero__subtitle">"La ética no es teoría, es práctica diaria"</p>
    </div>
  </section>

  <div class="content-container">

    <div class="content-card animate-fadeup">
      <div class="content-card__header content-card__header--green">
        <h2>📝 Conclusiones del aprendizaje</h2>
      </div>
      <div class="content-card__body">
        <div class="conclusion-list">

          <div class="conclusion-item">
            <div class="conclusion-num">1</div>
            <div>
              <h3>Derechos humanos y Carta de la Tierra: dos caras de la misma moneda</h3>
              <p>No basta con conocer mis derechos (Declaración Universal), sino que también tengo deberes (Carta de la Tierra). La dignidad humana y la sostenibilidad planetaria son inseparables.</p>
            </div>
          </div>

          <div class="conclusion-item">
            <div class="conclusion-num">2</div>
            <div>
              <h3>No hay un solo tipo de ciudadano ideal, sino complementariedad</h3>
              <p>Ser ciudadano responsable es valioso, pero insuficiente si no avanzo hacia la participación organizada y, eventualmente, hacia la exigencia de justicia estructural.</p>
            </div>
          </div>

          <div class="conclusion-item">
            <div class="conclusion-num">3</div>
            <div>
              <h3>El diálogo no es solo hablar, es un método ético</h3>
              <p>Escuchar al otro no es debilidad, sino la única vía para acuerdos duraderos.</p>
            </div>
          </div>

          <div class="conclusion-item">
            <div class="conclusion-num">4</div>
            <div>
              <h3>La empatía se entrena, no es un don</h3>
              <p>Rogers mostró que la empatía es una habilidad que se puede y debe desarrollar. No es sentir lástima, es ponerse en los zapatos del otro.</p>
            </div>
          </div>

          <div class="conclusion-item">
            <div class="conclusion-num">5</div>
            <div>
              <h3>Cuidar no es opcional, es supervivencia</h3>
              <p>La frase de Toro: "aprendemos a cuidar o perecemos". La ética del cuidado no es una moda ni una opción: es una necesidad colectiva.</p>
            </div>
          </div>

        </div>
      </div>
    </div>

    <div class="content-card animate-fadeup delay-1">
      <div class="content-card__header content-card__header--blue">
        <h2>💡 Reflexión final del curso</h2>
      </div>
      <div class="content-card__body">
        <blockquote class="ethics-quote">
          <p>"El conocimiento sin compromiso es inerte. La ética sin acción es decoración."</p>
        </blockquote>
        <p>Este recorrido por la Carta de la Tierra, los tipos de ciudadanía, el diálogo ético, la empatía y la ética planetaria no termina aquí. Termina donde tú decides actuar.</p>
      </div>
    </div>

    <div class="content-card animate-fadeup delay-2">
      <div class="content-card__header content-card__header--purple">
        <h2>🗺️ Tu recorrido por Ética Viva</h2>
      </div>
      <div class="content-card__body">
        <div class="journey-steps">
          <a href="?page=carta-tierra"     class="journey-step journey-step--green">🌍<span>Carta Tierra</span></a>
          <div class="journey-arrow">→</div>
          <a href="?page=tipo-ciudadano"   class="journey-step journey-step--blue">👥<span>Ciudadanía</span></a>
          <div class="journey-arrow">→</div>
          <a href="?page=dialogo-etica"    class="journey-step journey-step--teal">💬<span>Diálogo</span></a>
          <div class="journey-arrow">→</div>
          <a href="?page=empatia"          class="journey-step journey-step--coral">🤝<span>Empatía</span></a>
          <div class="journey-arrow">→</div>
          <a href="?page=etica-planetaria" class="journey-step journey-step--purple">✨<span>Ética Planetaria</span></a>
          <div class="journey-arrow">→</div>
          <div class="journey-step journey-step--gold current-step">🎓<span>¡Aquí estás!</span></div>
        </div>
      </div>
    </div>

    <div class="content-card animate-fadeup cta-card">
      <div class="cta-card__body">
        <h2>🌿 ¡Sigue el camino!</h2>
        <p>La ética viva no termina en el aula. Cada decisión cotidiana es una oportunidad de práctica.</p>
        <a href="?page=home" class="btn btn--primary">🏠 Volver al inicio</a>
      </div>
    </div>

  </div>
</main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
