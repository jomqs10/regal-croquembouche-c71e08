<?php

require __DIR__ . '/lib/site.php';

$projects = portfolio_load_projects();
$groups = portfolio_project_groups();
$projectsByGroup = [];

foreach ($groups as $groupKey => $group) {
    $projectsByGroup[$groupKey] = [];
}

foreach ($projects as $project) {
    $groupKey = portfolio_clean_group($project['portfolio_group'] ?? 'ux-ui');
    $projectsByGroup[$groupKey][] = $project;
}
?>
<!doctype html>
<html lang="pt-BR">
  <?php portfolio_render_head('Projetos | joaomarcos.design', 'Cases organizados por UX/UI, SaaS e Branding.'); ?>
  <body>
    <a class="skip-link" href="#conteudo">pular para o conte&uacute;do</a>

    <div class="page-shell">
      <?php portfolio_render_header('projetos'); ?>

      <main id="conteudo">
        <section class="page-hero section-grid" aria-labelledby="page-title">
          <div>
            <p class="eyebrow">projetos</p>
            <h1 id="page-title">cases por categoria.</h1>
          </div>
          <p>
            Projetos organizados por tipo de entrega para facilitar a leitura: UX/UI,
            SaaS e Branding. Cada case pode ser atualizado pelo painel.
          </p>
        </section>

        <nav class="project-category-nav section-grid" aria-label="Categorias de projetos">
          <?php foreach ($groups as $groupKey => $group): ?>
            <a href="#<?= portfolio_h($groupKey) ?>">
              <span><?= portfolio_h($group['label']) ?></span>
              <strong aria-label="<?= count($projectsByGroup[$groupKey]) ?> projetos">
                <?= count($projectsByGroup[$groupKey]) ?>
              </strong>
            </a>
          <?php endforeach; ?>
        </nav>

        <section class="projects-category-list" aria-label="Projetos por categoria">
          <?php foreach ($groups as $groupKey => $group): ?>
            <div class="project-category-section section-grid" id="<?= portfolio_h($groupKey) ?>">
              <header class="project-category-heading">
                <div>
                  <h2><?= portfolio_h($group['label']) ?></h2>
                </div>
                <p><?= portfolio_h($group['description']) ?></p>
              </header>

              <?php if ($projectsByGroup[$groupKey] === []): ?>
                <p class="empty-projects">Nenhum projeto cadastrado nesta categoria ainda.</p>
              <?php endif; ?>

              <?php foreach ($projectsByGroup[$groupKey] as $project): ?>
                <?php portfolio_render_project_card($project, 'project-card-large'); ?>
              <?php endforeach; ?>
            </div>
          <?php endforeach; ?>
        </section>
      </main>

      <?php portfolio_render_footer(); ?>
    </div>

    <?php portfolio_render_project_viewer(); ?>
    <?php portfolio_render_scripts(); ?>
  </body>
</html>
