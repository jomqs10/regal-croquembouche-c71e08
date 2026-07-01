<?php

require __DIR__ . '/lib/site.php';
?>
<!doctype html>
<html lang="pt-BR">
  <?php portfolio_render_head('Sobre | joaomarcos.design', 'Sobre Joao Marcos, Product Designer.'); ?>
  <body>
    <a class="skip-link" href="#conteudo">pular para o conte&uacute;do</a>

    <div class="page-shell">
      <?php portfolio_render_header('sobre'); ?>

      <main id="conteudo">
        <section class="page-hero section-grid" aria-labelledby="about-title">
          <div>
            <p class="eyebrow">sobre mim</p>
            <h1 id="about-title">designer de produto com foco em criar solu&ccedil;&otilde;es com prop&oacute;sito.</h1>
          </div>
          <p>
            Atuo no cruzamento entre design, tecnologia e neg&oacute;cio para transformar problemas
            complexos em produtos digitais claros, &uacute;teis e desej&aacute;veis.
          </p>
        </section>

        <section class="about-page section-grid" aria-labelledby="about-approach-title">
          <div class="portrait-wrap portrait-large">
            <img src="assets/portrait.webp" alt="Retrato de Joao Marcos" width="612" height="792" decoding="async" />
          </div>
          <div class="about-page-copy">
            <p class="section-kicker">minha abordagem</p>
            <h2 id="about-approach-title">design claro para produtos que precisam funcionar no mundo real.</h2>
            <p>
              Conecto pesquisa, estrat&eacute;gia e interface para transformar necessidades de pessoas
              e objetivos de neg&oacute;cio em experi&ecirc;ncias consistentes.
            </p>
            <p>
              Acredito em processos colaborativos, decis&otilde;es baseadas em dados e design centrado
              no ser humano, sem perder de vista consist&ecirc;ncia, escala e impacto para o neg&oacute;cio.
            </p>
          </div>
        </section>

        <section class="capabilities section-grid" aria-labelledby="capabilities-title">
          <div class="section-heading">
            <p class="section-kicker">o que fa&ccedil;o</p>
            <h2 id="capabilities-title">especialidades</h2>
          </div>

          <article class="capability-card">
            <span class="service-icon icon-lilac"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></span>
            <h3>Pesquisa & Descoberta</h3>
            <p>Entendo problemas, usu&aacute;rios, contexto e oportunidades para orientar decis&otilde;es.</p>
          </article>
          <article class="capability-card">
            <span class="service-icon icon-coral"><i class="fa-solid fa-table-cells-large" aria-hidden="true"></i></span>
            <h3>UX & Estrat&eacute;gia</h3>
            <p>Estruturo jornadas, fluxos e experi&ecirc;ncias que conectam usu&aacute;rio e neg&oacute;cio.</p>
          </article>
          <article class="capability-card">
            <span class="service-icon icon-mint"><i class="fa-solid fa-pencil-ruler" aria-hidden="true"></i></span>
            <h3>Interface Design</h3>
            <p>Crio interfaces claras, acess&iacute;veis, consistentes e prontas para evoluir.</p>
          </article>
          <article class="capability-card">
            <span class="service-icon icon-blue"><i class="fa-solid fa-layer-group" aria-hidden="true"></i></span>
            <h3>Design System</h3>
            <p>Organizo componentes, padr&otilde;es e documenta&ccedil;&atilde;o para escalar produto.</p>
          </article>
        </section>
      </main>

      <?php portfolio_render_footer(); ?>
    </div>

    <?php portfolio_render_project_viewer(); ?>
    <?php portfolio_render_scripts(); ?>
  </body>
</html>
