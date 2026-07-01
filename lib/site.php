<?php

declare(strict_types=1);

require_once __DIR__ . '/projects.php';

function portfolio_render_head(string $title, string $description = 'Portfolio de UX/UI e Product Design de Joao Marcos.'): void
{
    ?>
    <head>
      <meta charset="utf-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1" />
      <meta name="description" content="<?= portfolio_h($description) ?>" />
      <meta name="theme-color" content="#ffffff" />
      <link rel="icon" href="assets/logos/favicon.svg" type="image/svg+xml" />
      <title><?= portfolio_h($title) ?></title>
      <link rel="preconnect" href="https://fonts.googleapis.com" />
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
      <link
        href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet"
      />
      <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        crossorigin="anonymous"
        referrerpolicy="no-referrer"
      />
      <link rel="stylesheet" href="styles.css" />
    </head>
    <?php
}

function portfolio_nav_items(): array
{
    return [
        'projetos' => ['label' => 'projetos', 'href' => 'projetos.php'],
        'sobre' => ['label' => 'sobre', 'href' => 'sobre.php'],
        'processo' => ['label' => 'processo', 'href' => 'processo.php'],
        'contato' => ['label' => 'contato', 'href' => 'contato.php'],
    ];
}

function portfolio_render_header(string $active = ''): void
{
    ?>
    <header class="site-header" aria-label="Cabecalho">
      <button
        class="menu-toggle icon-button"
        type="button"
        data-menu-open
        aria-controls="mobile-menu"
        aria-expanded="false"
        aria-label="Abrir menu"
      >
        <i class="fa-solid fa-bars" aria-hidden="true"></i>
      </button>

      <a class="brand" href="index.php" aria-label="joaomarcos.design - inicio">
        <img src="Logo/logo.png" alt="joaomarcos.design" width="800" height="350" />
      </a>

      <nav class="main-nav" aria-label="Navegacao principal">
        <?php foreach (portfolio_nav_items() as $key => $item): ?>
          <a
            class="<?= $active === $key ? 'is-active' : '' ?>"
            href="<?= portfolio_h($item['href']) ?>"
            <?= $active === $key ? 'aria-current="page"' : '' ?>
          >
            <?= portfolio_h($item['label']) ?>
          </a>
        <?php endforeach; ?>
      </nav>

      <div class="header-actions">
        <a class="button button-dark" href="projetos.php">
          <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
          <span>ver projetos</span>
        </a>
      </div>
    </header>

    <div class="side-menu" data-side-menu hidden>
      <button class="side-menu-backdrop" type="button" data-menu-close aria-label="Fechar menu"></button>
      <aside
        class="side-menu-panel"
        id="mobile-menu"
        role="dialog"
        aria-modal="true"
        aria-label="Menu principal"
        tabindex="-1"
      >
        <div class="side-menu-header">
          <a class="brand" href="index.php" aria-label="joaomarcos.design - inicio">
            <img src="Logo/logo.png" alt="joaomarcos.design" width="800" height="350" />
          </a>
          <button class="icon-button" type="button" data-menu-close aria-label="Fechar menu">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
          </button>
        </div>

        <nav class="side-nav" aria-label="Navegacao principal no menu lateral">
          <?php foreach (portfolio_nav_items() as $key => $item): ?>
            <a
              class="<?= $active === $key ? 'is-active' : '' ?>"
              href="<?= portfolio_h($item['href']) ?>"
              data-menu-link
              <?= $active === $key ? 'aria-current="page"' : '' ?>
            >
              <span><?= portfolio_h($item['label']) ?></span>
              <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
          <?php endforeach; ?>
        </nav>

        <a class="button button-primary side-menu-cta" href="contato.php" data-menu-link>
          <span>entrar em contato</span>
          <i class="fa-regular fa-envelope" aria-hidden="true"></i>
        </a>
      </aside>
    </div>
    <?php
}

function portfolio_render_footer(): void
{
    ?>
    <footer class="site-footer">
      <a class="brand" href="index.php">
        <img src="Logo/logo.png" alt="joaomarcos.design" width="800" height="350" />
      </a>
      <p>Product designer criando experiencias digitais claras, uteis e desejaveis.</p>
      <div class="social-links" aria-label="Redes sociais">
        <a href="mailto:joaomarcosdesign@outlook.com" aria-label="E-mail">
          <i class="fa-regular fa-envelope" aria-hidden="true"></i>
        </a>
        <a href="https://www.linkedin.com/in/joao-marcos-quintiliano-dos-santos/" target="_blank" rel="noreferrer" aria-label="LinkedIn">
          <i class="fa-brands fa-linkedin-in" aria-hidden="true"></i>
        </a>
        <a href="https://wa.me/5513981624412" target="_blank" rel="noreferrer" aria-label="WhatsApp">
          <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
        </a>
      </div>
    </footer>
    <?php
}

function portfolio_render_project_viewer(): void
{
    ?>
    <div class="project-viewer" data-project-viewer hidden>
      <div class="project-viewer-backdrop" data-viewer-close></div>
      <section
        class="project-viewer-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="project-viewer-title"
        tabindex="-1"
      >
        <header class="project-viewer-header">
          <div>
            <p class="section-kicker">visualizar projeto</p>
            <h2 id="project-viewer-title">Projeto</h2>
          </div>
          <div class="project-viewer-actions">
            <a class="button button-light" data-viewer-detail href="projetos.php" hidden>
              <span>ver detalhes</span>
              <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
            </a>
            <button class="icon-button" type="button" data-viewer-close aria-label="Fechar visualizacao">
              <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
          </div>
        </header>
        <div class="project-viewer-stage" data-viewer-stage></div>
      </section>
    </div>
    <?php
}

function portfolio_project_style(array $project): string
{
    return sprintf(
        '--project-bg: %s; --project-accent: %s;',
        portfolio_h((string) ($project['background'] ?? '#f5f0ff')),
        portfolio_h((string) ($project['accent'] ?? '#0056e0'))
    );
}

function portfolio_project_page_url(array $project): string
{
    return 'projeto.php?id=' . rawurlencode((string) ($project['id'] ?? ''));
}

function portfolio_render_project_card(array $project, string $className = ''): void
{
    $title = (string) ($project['title'] ?? 'Projeto');
    $detailUrl = portfolio_project_page_url($project);
    ?>
    <article class="project-card <?= portfolio_h($className) ?>" style="<?= portfolio_project_style($project) ?>">
      <?php if (!empty($project['image'])): ?>
        <img
          src="<?= portfolio_h((string) $project['image']) ?>"
          alt="<?= portfolio_h((string) ($project['image_alt'] ?: 'Previa do projeto ' . $title)) ?>"
          loading="lazy"
          decoding="async"
        />
      <?php endif; ?>
      <div class="project-meta">
        <span><?= portfolio_h((string) ($project['category'] ?? 'Projeto')) ?></span>
        <h3><?= portfolio_h($title) ?></h3>
        <p><?= portfolio_h((string) ($project['summary'] ?? '')) ?></p>
        <strong>ver projeto</strong>
      </div>
      <a
        class="project-hit"
        href="<?= portfolio_h($detailUrl) ?>"
        aria-label="Ver projeto <?= portfolio_h($title) ?>"
      ></a>
    </article>
    <?php
}

function portfolio_render_scripts(): void
{
    ?>
    <script src="script.js"></script>
    <?php
}
