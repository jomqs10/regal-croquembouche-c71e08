<?php

require __DIR__ . '/lib/site.php';

$projects = portfolio_load_projects();
$project = portfolio_find_project($projects, (string) ($_GET['id'] ?? ''));

if ($project === null) {
    http_response_code(404);
}

$title = $project ? (string) $project['title'] : 'Projeto nao encontrado';
$viewerAsset = $project ? trim((string) ($project['viewer_asset'] ?? '')) : '';
$viewerType = $project ? trim((string) ($project['viewer_type'] ?? 'image')) : 'image';
$caseSections = [
    'context' => ['Contexto', 'fa-solid fa-bullseye'],
    'problem' => ['Problema', 'fa-solid fa-circle-exclamation'],
    'role' => ['Meu papel', 'fa-regular fa-user'],
    'process' => ['Processo', 'fa-solid fa-route'],
    'solution' => ['Solucao', 'fa-regular fa-lightbulb'],
    'result' => ['Resultado', 'fa-solid fa-arrow-trend-up'],
    'reflection' => ['Reflexao', 'fa-regular fa-comment'],
];
?>
<!doctype html>
<html lang="pt-BR">
  <?php portfolio_render_head($title . ' | joaomarcos.design', 'Detalhe de case de Product Design e UX/UI.'); ?>
  <body>
    <a class="skip-link" href="#conteudo">pular para o conte&uacute;do</a>

    <div class="page-shell">
      <?php portfolio_render_header('projetos'); ?>

      <main id="conteudo">
        <?php if ($project === null): ?>
          <section class="page-hero section-grid">
            <div>
              <p class="eyebrow">erro 404</p>
              <h1>projeto n&atilde;o encontrado.</h1>
            </div>
            <p>O case solicitado n&atilde;o existe ou foi removido.</p>
            <a class="button button-primary" href="projetos.php">
              <span>voltar para projetos</span>
              <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            </a>
          </section>
        <?php else: ?>
          <section class="case-hero section-grid" style="<?= portfolio_project_style($project) ?>" aria-labelledby="case-title">
            <div class="case-hero-copy">
              <a class="text-link" href="projetos.php">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                <span>todos os projetos</span>
              </a>
              <p class="eyebrow"><?= portfolio_h((string) ($project['category'] ?? 'Projeto')) ?></p>
              <h1 id="case-title"><?= portfolio_h($title) ?></h1>
              <p class="hero-lede"><?= portfolio_h((string) ($project['summary'] ?? '')) ?></p>
              <dl class="case-meta">
                <div>
                  <dt>Ano</dt>
                  <dd><?= portfolio_h((string) ($project['year'] ?: 'Em breve')) ?></dd>
                </div>
                <div>
                  <dt>Papel</dt>
                  <dd><?= portfolio_h((string) ($project['role'] ?: 'Product Designer')) ?></dd>
                </div>
              </dl>
              <?php if ($viewerAsset !== ''): ?>
                <button
                  class="button button-primary"
                  type="button"
                  data-viewer-open
                  data-viewer-src="<?= portfolio_h($viewerAsset) ?>"
                  data-viewer-type="<?= portfolio_h($viewerType ?: 'image') ?>"
                  data-viewer-title="<?= portfolio_h($title) ?>"
                  data-viewer-detail="<?= portfolio_h(portfolio_project_page_url($project)) ?>"
                >
                  <span>visualizar case completo</span>
                  <i class="fa-solid fa-up-right-and-down-left-from-center" aria-hidden="true"></i>
                </button>
              <?php elseif (!empty($project['url']) && $project['url'] !== '#'): ?>
                <a class="button button-primary" href="<?= portfolio_h((string) $project['url']) ?>" target="_blank" rel="noreferrer">
                  <span>abrir projeto</span>
                  <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                </a>
              <?php endif; ?>
            </div>

            <?php if (!empty($project['image'])): ?>
              <figure class="case-hero-image">
                <img
                  src="<?= portfolio_h((string) $project['image']) ?>"
                  alt="<?= portfolio_h((string) ($project['image_alt'] ?: 'Previa do projeto ' . $title)) ?>"
                  loading="lazy"
                  decoding="async"
                />
              </figure>
            <?php endif; ?>
          </section>

          <section class="case-sections section-grid" aria-label="Estrutura do case">
            <?php foreach ($caseSections as $field => [$label, $icon]): ?>
              <?php
                $text = trim((string) ($project[$field] ?? ''));
                if ($text === '') {
                    $text = 'Conteudo em construcao. Atualize este campo pelo painel de projetos.';
                }
              ?>
              <article class="case-section">
                <span class="case-section-icon"><i class="<?= portfolio_h($icon) ?>" aria-hidden="true"></i></span>
                <div>
                  <p class="section-kicker"><?= portfolio_h($label) ?></p>
                  <p><?= nl2br(portfolio_h($text)) ?></p>
                </div>
              </article>
            <?php endforeach; ?>
          </section>
        <?php endif; ?>
      </main>

      <?php portfolio_render_footer(); ?>
    </div>

    <?php portfolio_render_project_viewer(); ?>
    <?php portfolio_render_scripts(); ?>
  </body>
</html>
