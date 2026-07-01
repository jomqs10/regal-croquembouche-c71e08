<?php

require __DIR__ . '/lib/site.php';
?>
<!doctype html>
<html lang="pt-BR">
  <?php portfolio_render_head('Processo | joaomarcos.design', 'Processo de trabalho em UX/UI e Product Design.'); ?>
  <body>
    <a class="skip-link" href="#conteudo">pular para o conte&uacute;do</a>

    <div class="page-shell">
      <?php portfolio_render_header('processo'); ?>

      <main id="conteudo">
        <section class="page-hero section-grid" aria-labelledby="process-title">
          <div>
            <p class="eyebrow">processo</p>
            <h1 id="process-title">do problema &agrave; solu&ccedil;&atilde;o, com m&eacute;todo e clareza.</h1>
          </div>
          <p>
            Um processo flex&iacute;vel, mas estruturado, para descobrir o problema certo,
            testar caminhos e entregar experi&ecirc;ncias consistentes.
          </p>
        </section>

        <section class="process-page-grid section-grid" aria-label="Etapas do processo">
          <article class="process-step-card">
            <span class="process-icon"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></span>
            <p class="section-kicker">01</p>
            <h2>Descobrir</h2>
            <p>Pesquisa, entrevistas, dados, contexto do produto e alinhamento do problema.</p>
          </article>
          <article class="process-step-card">
            <span class="process-icon"><i class="fa-solid fa-bullseye" aria-hidden="true"></i></span>
            <p class="section-kicker">02</p>
            <h2>Definir</h2>
            <p>Sintese de insights, criterios de decisao, jornada e escopo de oportunidade.</p>
          </article>
          <article class="process-step-card">
            <span class="process-icon"><i class="fa-solid fa-cube" aria-hidden="true"></i></span>
            <p class="section-kicker">03</p>
            <h2>Desenvolver</h2>
            <p>Arquitetura, wireframes, interface, prototipos, testes e refinamento visual.</p>
          </article>
          <article class="process-step-card">
            <span class="process-icon"><i class="fa-regular fa-circle-check" aria-hidden="true"></i></span>
            <p class="section-kicker">04</p>
            <h2>Entregar</h2>
            <p>Especifica&ccedil;&atilde;o, handoff, componentes, documenta&ccedil;&atilde;o e acompanhamento.</p>
          </article>
        </section>
      </main>

      <?php portfolio_render_footer(); ?>
    </div>

    <?php portfolio_render_project_viewer(); ?>
    <?php portfolio_render_scripts(); ?>
  </body>
</html>
