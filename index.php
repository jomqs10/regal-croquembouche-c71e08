<?php

require __DIR__ . '/lib/site.php';

$projects = portfolio_load_projects();
$featuredProjects = array_slice(array_values(array_filter(
    $projects,
    static fn (array $project): bool => !empty($project['featured'])
)), 0, 3);
?>
<!doctype html>
<html lang="pt-BR">
  <?php portfolio_render_head('joaomarcos.design | Product Designer'); ?>
  <body>
    <a class="skip-link" href="#conteudo">pular para o conte&uacute;do</a>

    <div class="page-shell">
      <?php portfolio_render_header('inicio'); ?>

      <main id="conteudo">
        <section class="hero section-grid home-hero" aria-labelledby="hero-title">
          <div class="hero-copy">
            <p class="eyebrow">product designer</p>
            <h1 id="hero-title">
              produtos digitais claros, &uacute;teis e <span>mais simples.</span>
            </h1>
            <p class="hero-lede">
              Portf&oacute;lio de UX/UI com cases, processo e uma abordagem centrada em pessoas,
              neg&oacute;cios e tecnologia.
            </p>

            <div class="hero-actions" aria-label="Acoes principais">
              <a class="button button-primary" href="projetos.php">
                <span>ver projetos</span>
                <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
              </a>
              <a class="text-link" href="sobre.php">
                <span>sobre mim</span>
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
              </a>
            </div>

            <div class="worked-with" aria-label="Empresas com quem ja trabalhei">
              <span>j&aacute; trabalhei com</span>
              <ul>
                <li><img src="Empresas/GrupoHolistica.png" alt="Grupo Holistica" width="800" height="350" /></li>
                <li><img src="Empresas/Holistica.png" alt="Holistica" width="800" height="350" /></li>
                <li><img src="Empresas/Holtec.png" alt="Holtec" width="800" height="350" /></li>
              </ul>
            </div>
          </div>

          <div class="hero-visual" aria-label="Previa de interfaces digitais">
            <img
              src="assets/hero-product.webp"
              alt="Mockups de aplicativo financeiro em telas moveis"
              width="833"
              height="450"
              fetchpriority="high"
              decoding="async"
            />
          </div>
        </section>

        <section class="home-directory section-grid" aria-labelledby="directory-title">
          <div class="section-heading">
            <p class="section-kicker">explorar</p>
            <h2 id="directory-title">navegue pelo portf&oacute;lio</h2>
          </div>

          <a class="directory-card" href="projetos.php">
            <span><i class="fa-solid fa-table-cells-large" aria-hidden="true"></i></span>
            <h3>Projetos</h3>
            <p>Cases, desafios, solu&ccedil;&otilde;es e resultados.</p>
          </a>

          <a class="directory-card" href="sobre.php">
            <span><i class="fa-regular fa-user" aria-hidden="true"></i></span>
            <h3>Sobre</h3>
            <p>Minha experi&ecirc;ncia, atua&ccedil;&atilde;o e foco de trabalho.</p>
          </a>

          <a class="directory-card" href="processo.php">
            <span><i class="fa-solid fa-route" aria-hidden="true"></i></span>
            <h3>Processo</h3>
            <p>Como saio do problema at&eacute; uma entrega clara.</p>
          </a>

          <a class="directory-card" href="contato.php">
            <span><i class="fa-regular fa-paper-plane" aria-hidden="true"></i></span>
            <h3>Contato</h3>
            <p>Vamos conversar sobre produto, UX e interface.</p>
          </a>
        </section>

        <section class="home-projects section-grid" aria-labelledby="featured-title">
          <div class="section-heading">
            <p class="section-kicker">em destaque</p>
            <h2 id="featured-title">cases recentes</h2>
          </div>

          <div class="project-card-list">
            <?php if ($featuredProjects === []): ?>
              <p class="empty-projects">Nenhum projeto em destaque cadastrado ainda.</p>
            <?php endif; ?>

            <?php foreach ($featuredProjects as $project): ?>
              <?php portfolio_render_project_card($project); ?>
            <?php endforeach; ?>
          </div>

          <div class="home-summary-card">
            <p class="section-kicker">abordagem</p>
            <h2>Design para reduzir ru&iacute;do e aumentar clareza.</h2>
            <p>
              Pesquisa, estrat&eacute;gia, interface e design system trabalhando juntos para gerar
              valor real em produtos digitais.
            </p>
            <a class="text-link" href="processo.php">
              <span>ver processo</span>
              <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
            </a>
          </div>
        </section>
      </main>

      <?php portfolio_render_footer(); ?>
    </div>

    <?php portfolio_render_project_viewer(); ?>
    <?php portfolio_render_scripts(); ?>
  </body>
</html>
