<?php

declare(strict_types=1);

session_start();

require __DIR__ . '/lib/projects.php';

$config = portfolio_config();
$projects = portfolio_load_projects();
$messages = [];
$errors = [];

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

function admin_is_logged_in(): bool
{
    return !empty($_SESSION['portfolio_admin']);
}

function admin_require_csrf(): bool
{
    return hash_equals((string) ($_SESSION['csrf'] ?? ''), (string) ($_POST['csrf'] ?? ''));
}

if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: admin.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
    if (hash_equals((string) $config['admin_password'], (string) ($_POST['password'] ?? ''))) {
        $_SESSION['portfolio_admin'] = true;
        header('Location: admin.php');
        exit;
    }

    $errors[] = 'Senha invalida.';
}

if (admin_is_logged_in() && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') !== 'login') {
    if (!admin_require_csrf()) {
        $errors[] = 'Sessao expirada. Recarregue a pagina e tente novamente.';
    } else {
        $action = (string) ($_POST['action'] ?? '');

        if ($action === 'delete') {
            $deleteId = (string) ($_POST['id'] ?? '');
            $projects = array_values(array_filter(
                $projects,
                static fn (array $project): bool => ($project['id'] ?? '') !== $deleteId
            ));

            if (portfolio_save_projects($projects)) {
                header('Location: admin.php?deleted=1');
                exit;
            }

            $errors[] = 'Nao foi possivel remover o projeto.';
        }

        if ($action === 'save') {
            $projectId = (string) ($_POST['id'] ?? '');
            $existing = $projectId !== '' ? portfolio_find_project($projects, $projectId) : null;
            $image = trim((string) ($_POST['current_image'] ?? ($existing['image'] ?? '')));
            $imageUrl = trim((string) ($_POST['image_url'] ?? ''));

            $upload = portfolio_upload_project_image($_FILES['image_file'] ?? []);

            if ($upload['error'] !== null) {
                $errors[] = $upload['error'];
            } elseif ($upload['path'] !== null) {
                $image = $upload['path'];
            } elseif ($imageUrl !== '') {
                $image = $imageUrl;
            }

            $project = portfolio_normalize_project([
                'title' => $_POST['title'] ?? '',
                'category' => $_POST['category'] ?? '',
                'summary' => $_POST['summary'] ?? '',
                'url' => $_POST['url'] ?? '#',
                'image' => $image,
                'image_alt' => $_POST['image_alt'] ?? '',
                'viewer_asset' => $_POST['viewer_asset'] ?? '',
                'viewer_type' => $_POST['viewer_type'] ?? 'image',
                'portfolio_group' => $_POST['portfolio_group'] ?? 'ux-ui',
                'accent' => $_POST['accent'] ?? '#0056e0',
                'background' => $_POST['background'] ?? '#f5f0ff',
                'featured' => $_POST['featured'] ?? '',
                'year' => $_POST['year'] ?? '',
                'role' => $_POST['role'] ?? '',
                'context' => $_POST['context'] ?? '',
                'problem' => $_POST['problem'] ?? '',
                'process' => $_POST['process'] ?? '',
                'solution' => $_POST['solution'] ?? '',
                'result' => $_POST['result'] ?? '',
                'reflection' => $_POST['reflection'] ?? '',
            ], $existing);

            $errors = array_merge($errors, portfolio_validate_project($project));

            if ($errors === []) {
                if ($existing !== null) {
                    foreach ($projects as $index => $item) {
                        if (($item['id'] ?? '') === $project['id']) {
                            $projects[$index] = $project;
                            break;
                        }
                    }
                } else {
                    array_unshift($projects, $project);
                }

                if (portfolio_save_projects($projects)) {
                    header('Location: admin.php?saved=1');
                    exit;
                }

                $errors[] = 'Nao foi possivel salvar o projeto.';
            }
        }
    }
}

if (isset($_GET['saved'])) {
    $messages[] = 'Projeto salvo com sucesso.';
}

if (isset($_GET['deleted'])) {
    $messages[] = 'Projeto removido.';
}

$editProject = null;
if (admin_is_logged_in() && isset($_GET['edit'])) {
    $editProject = portfolio_find_project($projects, (string) $_GET['edit']);
}

$formProject = $editProject ?? [
    'id' => '',
    'title' => '',
    'category' => '',
    'summary' => '',
    'url' => '#',
    'image' => '',
    'image_alt' => '',
    'viewer_asset' => '',
    'viewer_type' => 'image',
    'portfolio_group' => 'ux-ui',
    'accent' => '#0056e0',
    'background' => '#f5f0ff',
    'featured' => true,
    'year' => '',
    'role' => '',
    'context' => '',
    'problem' => '',
    'process' => '',
    'solution' => '',
    'result' => '',
    'reflection' => '',
];
?>
<!doctype html>
<html lang="pt-BR">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="icon" href="assets/logos/favicon.svg" type="image/svg+xml" />
    <title>Painel de projetos | jo&atilde;omarcos.design</title>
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
  <body class="admin-body">
    <main class="admin-shell">
      <header class="admin-header">
        <a class="brand" href="index.php">
          <img src="assets/logos/joaomarcos-design.webp" alt="joaomarcos.design" width="260" height="82" />
        </a>
        <div class="admin-header-actions">
          <a class="button button-dark" href="index.php">
            <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
            <span>ver site</span>
          </a>
          <?php if (admin_is_logged_in()): ?>
            <a class="icon-button" href="admin.php?logout=1" aria-label="Sair do painel">
              <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
            </a>
          <?php endif; ?>
        </div>
      </header>

      <?php foreach ($messages as $message): ?>
        <p class="admin-alert admin-alert-success"><?= portfolio_h($message) ?></p>
      <?php endforeach; ?>

      <?php foreach ($errors as $error): ?>
        <p class="admin-alert admin-alert-error"><?= portfolio_h($error) ?></p>
      <?php endforeach; ?>

      <?php if (!admin_is_logged_in()): ?>
        <section class="admin-card admin-login" aria-labelledby="login-title">
          <p class="section-kicker">painel</p>
          <h1 id="login-title">entrar para gerenciar projetos</h1>
          <form method="post" class="admin-form">
            <input type="hidden" name="action" value="login" />
            <label>
              <span>Senha</span>
              <input type="password" name="password" required autocomplete="current-password" />
            </label>
            <button class="button button-primary" type="submit">
              <i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i>
              <span>entrar</span>
            </button>
          </form>
        </section>
      <?php else: ?>
        <section class="admin-grid">
          <form class="admin-card admin-form" method="post" enctype="multipart/form-data" aria-labelledby="form-title">
            <input type="hidden" name="csrf" value="<?= portfolio_h((string) $_SESSION['csrf']) ?>" />
            <input type="hidden" name="action" value="save" />
            <input type="hidden" name="id" value="<?= portfolio_h((string) $formProject['id']) ?>" />
            <input type="hidden" name="current_image" value="<?= portfolio_h((string) $formProject['image']) ?>" />

            <div class="admin-card-title">
              <div>
                <p class="section-kicker"><?= $editProject ? 'editar projeto' : 'novo projeto' ?></p>
                <h1 id="form-title"><?= $editProject ? 'atualizar case' : 'cadastrar case' ?></h1>
              </div>
              <?php if ($editProject): ?>
                <a class="text-link" href="admin.php">
                  <span>novo</span>
                  <i class="fa-solid fa-plus" aria-hidden="true"></i>
                </a>
              <?php endif; ?>
            </div>

            <label>
              <span>Titulo</span>
              <input type="text" name="title" required value="<?= portfolio_h((string) $formProject['title']) ?>" />
            </label>

            <label>
              <span>Categoria do card</span>
              <input type="text" name="category" required value="<?= portfolio_h((string) $formProject['category']) ?>" />
            </label>

            <label>
              <span>Grupo do portf&oacute;lio</span>
              <select name="portfolio_group">
                <?php $selectedGroup = (string) ($formProject['portfolio_group'] ?? 'ux-ui'); ?>
                <?php foreach (portfolio_project_groups() as $groupKey => $group): ?>
                  <option value="<?= portfolio_h($groupKey) ?>" <?= $selectedGroup === $groupKey ? 'selected' : '' ?>>
                    <?= portfolio_h($group['label']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </label>

            <label>
              <span>Descricao curta</span>
              <textarea name="summary" rows="4" required><?= portfolio_h((string) $formProject['summary']) ?></textarea>
            </label>

            <div class="admin-form-row">
              <label>
                <span>Ano</span>
                <input type="text" name="year" value="<?= portfolio_h((string) ($formProject['year'] ?? '')) ?>" />
              </label>
              <label>
                <span>Meu papel</span>
                <input type="text" name="role" value="<?= portfolio_h((string) ($formProject['role'] ?? '')) ?>" />
              </label>
            </div>

            <label>
              <span>Link do case</span>
              <input type="text" name="url" value="<?= portfolio_h((string) $formProject['url']) ?>" placeholder="https://... ou #" />
            </label>

            <div class="admin-form-row">
              <label>
                <span>Arquivo para lightbox</span>
                <input
                  type="text"
                  name="viewer_asset"
                  value="<?= portfolio_h((string) ($formProject['viewer_asset'] ?? '')) ?>"
                  placeholder="assets/projects/projeto-view.jpg ou caminho.pdf"
                />
              </label>
              <label>
                <span>Tipo da lightbox</span>
                <select name="viewer_type">
                  <?php $viewerType = (string) ($formProject['viewer_type'] ?? 'image'); ?>
                  <option value="image" <?= $viewerType === 'image' ? 'selected' : '' ?>>Imagem</option>
                  <option value="pdf" <?= $viewerType === 'pdf' ? 'selected' : '' ?>>PDF</option>
                </select>
              </label>
            </div>

            <details class="admin-details" open>
              <summary>Conteudo da pagina do case</summary>

              <label>
                <span>Contexto</span>
                <textarea name="context" rows="4"><?= portfolio_h((string) ($formProject['context'] ?? '')) ?></textarea>
              </label>

              <label>
                <span>Problema</span>
                <textarea name="problem" rows="4"><?= portfolio_h((string) ($formProject['problem'] ?? '')) ?></textarea>
              </label>

              <label>
                <span>Processo</span>
                <textarea name="process" rows="4"><?= portfolio_h((string) ($formProject['process'] ?? '')) ?></textarea>
              </label>

              <label>
                <span>Solucao</span>
                <textarea name="solution" rows="4"><?= portfolio_h((string) ($formProject['solution'] ?? '')) ?></textarea>
              </label>

              <label>
                <span>Resultado</span>
                <textarea name="result" rows="4"><?= portfolio_h((string) ($formProject['result'] ?? '')) ?></textarea>
              </label>

              <label>
                <span>Reflexao</span>
                <textarea name="reflection" rows="4"><?= portfolio_h((string) ($formProject['reflection'] ?? '')) ?></textarea>
              </label>
            </details>

            <div class="admin-form-row">
              <label>
                <span>Cor de destaque</span>
                <input type="color" name="accent" value="<?= portfolio_h((string) $formProject['accent']) ?>" />
              </label>
              <label>
                <span>Fundo do card</span>
                <input type="color" name="background" value="<?= portfolio_h((string) $formProject['background']) ?>" />
              </label>
            </div>

            <label>
              <span>Imagem do projeto</span>
              <input type="file" name="image_file" accept="image/png,image/jpeg,image/webp,image/gif" />
            </label>

            <label>
              <span>Ou URL da imagem</span>
              <input type="url" name="image_url" placeholder="https://..." />
            </label>

            <label>
              <span>Texto alternativo da imagem</span>
              <input type="text" name="image_alt" value="<?= portfolio_h((string) $formProject['image_alt']) ?>" />
            </label>

            <?php if (!empty($formProject['image'])): ?>
              <figure class="admin-preview">
                <img src="<?= portfolio_h((string) $formProject['image']) ?>" alt="" />
                <figcaption>Imagem atual</figcaption>
              </figure>
            <?php endif; ?>

            <label class="admin-check">
              <input type="checkbox" name="featured" value="1" <?= !empty($formProject['featured']) ? 'checked' : '' ?> />
              <span>Mostrar em projetos em destaque</span>
            </label>

            <button class="button button-primary" type="submit">
              <i class="fa-regular fa-floppy-disk" aria-hidden="true"></i>
              <span>salvar projeto</span>
            </button>
          </form>

          <section class="admin-card admin-list" aria-labelledby="projects-list-title">
            <div class="admin-card-title">
              <div>
                <p class="section-kicker">projetos</p>
                <h2 id="projects-list-title">cases cadastrados</h2>
              </div>
            </div>

            <?php if ($projects === []): ?>
              <p class="empty-projects">Nenhum projeto cadastrado.</p>
            <?php endif; ?>

            <?php foreach ($projects as $project): ?>
              <article class="admin-project-item">
                <?php if (!empty($project['image'])): ?>
                  <img src="<?= portfolio_h((string) $project['image']) ?>" alt="" />
                <?php endif; ?>
                <div>
                  <span><?= portfolio_h((string) ($project['category'] ?? 'Projeto')) ?></span>
                  <h3><?= portfolio_h((string) ($project['title'] ?? 'Projeto')) ?></h3>
                  <p><?= portfolio_h((string) ($project['summary'] ?? '')) ?></p>
                </div>
                <div class="admin-project-actions">
                  <a class="icon-button" href="admin.php?edit=<?= portfolio_h((string) $project['id']) ?>" aria-label="Editar projeto">
                    <i class="fa-solid fa-pen" aria-hidden="true"></i>
                  </a>
                  <form method="post" onsubmit="return confirm('Remover este projeto?');">
                    <input type="hidden" name="csrf" value="<?= portfolio_h((string) $_SESSION['csrf']) ?>" />
                    <input type="hidden" name="action" value="delete" />
                    <input type="hidden" name="id" value="<?= portfolio_h((string) $project['id']) ?>" />
                    <button class="icon-button" type="submit" aria-label="Remover projeto">
                      <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                    </button>
                  </form>
                </div>
              </article>
            <?php endforeach; ?>
          </section>
        </section>
      <?php endif; ?>
    </main>

    <script src="script.js"></script>
  </body>
</html>
