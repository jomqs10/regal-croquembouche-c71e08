<?php

declare(strict_types=1);

function portfolio_config(): array
{
    static $config = null;

    if ($config === null) {
        $config = require __DIR__ . '/../config.php';
    }

    return $config;
}

function portfolio_h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function portfolio_data_dir(): string
{
    return __DIR__ . '/../data';
}

function portfolio_projects_file(): string
{
    return portfolio_data_dir() . '/projects.json';
}

function portfolio_upload_dir(): string
{
    return __DIR__ . '/../assets/projects';
}

function portfolio_default_projects(): array
{
    return [
        [
            'id' => 'holistica',
            'title' => 'Holística',
            'category' => 'E-commerce',
            'summary' => 'Redesign de experiencia para loja digital de suplementos, com foco em clareza, confianca e conversao.',
            'url' => '#',
            'image' => 'assets/projects/linkdin-thumb.jpg',
            'image_alt' => 'Previa do projeto Holistica',
            'viewer_asset' => 'assets/projects/linkdin-view.webp',
            'viewer_type' => 'image',
            'portfolio_group' => 'ux-ui',
            'accent' => '#9b1648',
            'background' => '#fff3f6',
            'featured' => true,
            'year' => '2026',
            'role' => 'Product Designer | UX/UI Designer',
            'context' => 'Projeto de e-commerce para organizar a experiencia de compra de suplementos e melhorar a percepcao de confianca da marca.',
            'problem' => 'A jornada precisava comunicar beneficios, categorias e ofertas com mais clareza, reduzindo atrito na navegacao e compra.',
            'process' => 'Pesquisa de referencias, personas, mapa de insights, arquitetura de informacao, wireframes e direcao visual para interface.',
            'solution' => 'Interface responsiva com hierarquia de ofertas, vitrines de produto, navegacao mais direta e identidade visual consistente.',
            'result' => 'Experiencia mais clara e confiavel para o usuario explorar produtos, entender ofertas e avancar na compra.',
            'reflection' => 'O case reforca como consistencia visual e arquitetura de informacao trabalham juntas para aumentar confianca.',
        ],
        [
            'id' => 'organizza',
            'title' => 'Organizza',
            'category' => 'Fintech',
            'summary' => 'Plataforma financeira para pequenos negocios organizarem suas financas com clareza.',
            'url' => '#',
            'image' => 'assets/project-organizza.webp',
            'image_alt' => 'Previa do projeto Organizza',
            'portfolio_group' => 'saas',
            'accent' => '#7757df',
            'background' => '#f5f0ff',
            'featured' => true,
            'year' => '2026',
            'role' => 'Product Designer',
            'context' => 'Produto financeiro criado para dar visibilidade de caixa, metas e clientes para pequenos negocios.',
            'problem' => 'Pequenas empresas precisavam acompanhar entradas, saidas e metas sem depender de ferramentas complexas.',
            'process' => 'Mapeamento de fluxos, priorizacao de jornadas financeiras, prototipos de baixa e alta fidelidade e validacao com usuarios.',
            'solution' => 'Interface mobile com resumo financeiro, atalhos de pagamentos, metas mensais e lista de clientes.',
            'result' => 'Experiencia mais clara para acompanhamento financeiro e tomada de decisao diaria.',
            'reflection' => 'O maior aprendizado foi equilibrar densidade de informacao com uma leitura simples no mobile.',
        ],
        [
            'id' => 'alura-para-empresas',
            'title' => 'Alura para Empresas',
            'category' => 'Educacao',
            'summary' => 'Dashboard B2B para gestao de educacao corporativa com dados e acompanhamento de times.',
            'url' => '#',
            'image' => 'assets/project-alura.webp',
            'image_alt' => 'Previa do projeto Alura para Empresas',
            'portfolio_group' => 'saas',
            'accent' => '#0b956b',
            'background' => '#edf9f3',
            'featured' => true,
            'year' => '2026',
            'role' => 'UX/UI Designer',
            'context' => 'Dashboard B2B para acompanhamento de educacao corporativa em times.',
            'problem' => 'Gestores precisavam visualizar progresso, engajamento e indicadores sem perder tempo cruzando planilhas.',
            'process' => 'Organizacao de metricas, desenho de arquitetura de informacao, componentes de dashboard e validacao de leitura.',
            'solution' => 'Painel modular com cards de status, filtros, rankings e acompanhamento de trilhas.',
            'result' => 'Leitura mais rapida do desempenho dos times e mais clareza para a tomada de decisao.',
            'reflection' => 'Dashboards bons dependem menos de enfeite e mais de hierarquia, contraste e ritmo de leitura.',
        ],
        [
            'id' => 'vitta',
            'title' => 'Vitta',
            'category' => 'Saude',
            'summary' => 'Aplicativo para acompanhamento de habitos saudaveis com foco em bem-estar e rotina.',
            'url' => '#',
            'image' => 'assets/project-vitta.webp',
            'image_alt' => 'Previa do projeto Vitta',
            'portfolio_group' => 'ux-ui',
            'accent' => '#d76c18',
            'background' => '#fff0e8',
            'featured' => true,
            'year' => '2026',
            'role' => 'Product Designer',
            'context' => 'Aplicativo de saude e bem-estar para acompanhamento de habitos e rotina.',
            'problem' => 'Usuarios tinham dificuldade para manter consistencia em habitos saudaveis sem uma experiencia acolhedora.',
            'process' => 'Pesquisa de rotina, definicao de jornadas, prototipacao de acompanhamento e ajustes de tom visual.',
            'solution' => 'App com metas, lembretes, historico e acompanhamento visual de progresso.',
            'result' => 'Experiencia mais simples para registrar habitos e acompanhar evolucao no dia a dia.',
            'reflection' => 'Produtos de saude precisam comunicar progresso com cuidado, sem gerar pressao desnecessaria.',
        ],
    ];
}

function portfolio_ensure_storage(): void
{
    foreach ([portfolio_data_dir(), portfolio_upload_dir()] as $dir) {
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
    }

    if (!file_exists(portfolio_projects_file())) {
        portfolio_save_projects(portfolio_default_projects());
    }
}

function portfolio_load_projects(): array
{
    portfolio_ensure_storage();

    $json = file_get_contents(portfolio_projects_file());
    $projects = json_decode((string) $json, true);

    if (!is_array($projects)) {
        return portfolio_default_projects();
    }

    return array_values(array_filter($projects, 'is_array'));
}

function portfolio_save_projects(array $projects): bool
{
    if (!is_dir(portfolio_data_dir())) {
        mkdir(portfolio_data_dir(), 0775, true);
    }

    $json = json_encode(
        array_values($projects),
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );

    if ($json === false) {
        return false;
    }

    return file_put_contents(portfolio_projects_file(), $json . PHP_EOL, LOCK_EX) !== false;
}

function portfolio_slugify(string $value): string
{
    $value = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value) ?: $value;
    $value = strtolower($value);
    $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
    $value = trim($value, '-');

    return $value !== '' ? $value : 'projeto';
}

function portfolio_project_id(string $title): string
{
    return portfolio_slugify($title) . '-' . substr(bin2hex(random_bytes(4)), 0, 8);
}

function portfolio_clean_color(?string $value, string $fallback): string
{
    $value = trim((string) $value);

    return preg_match('/^#[0-9a-fA-F]{6}$/', $value) ? $value : $fallback;
}

function portfolio_project_groups(): array
{
    return [
        'ux-ui' => [
            'label' => 'UX/UI',
            'description' => 'Interfaces, jornadas, pesquisa, prototipos e experiencias digitais.',
        ],
        'saas' => [
            'label' => 'SaaS',
            'description' => 'Produtos digitais, dashboards, plataformas e ferramentas escalaveis.',
        ],
        'branding' => [
            'label' => 'Branding',
            'description' => 'Identidade visual, sistemas de marca e direcao visual para produtos.',
        ],
    ];
}

function portfolio_clean_group(?string $value): string
{
    $value = trim((string) $value);

    return array_key_exists($value, portfolio_project_groups()) ? $value : 'ux-ui';
}

function portfolio_normalize_project(array $input, ?array $existing = null): array
{
    $title = trim((string) ($input['title'] ?? ''));
    $id = (string) ($existing['id'] ?? '');

    if ($id === '') {
        $id = portfolio_project_id($title);
    }

    return [
        'id' => $id,
        'title' => $title,
        'category' => trim((string) ($input['category'] ?? '')),
        'summary' => trim((string) ($input['summary'] ?? '')),
        'url' => trim((string) ($input['url'] ?? '#')) ?: '#',
        'image' => trim((string) ($input['image'] ?? ($existing['image'] ?? ''))),
        'image_alt' => trim((string) ($input['image_alt'] ?? ($existing['image_alt'] ?? ''))),
        'viewer_asset' => trim((string) ($input['viewer_asset'] ?? ($existing['viewer_asset'] ?? ''))),
        'viewer_type' => trim((string) ($input['viewer_type'] ?? ($existing['viewer_type'] ?? 'image'))) ?: 'image',
        'portfolio_group' => portfolio_clean_group($input['portfolio_group'] ?? ($existing['portfolio_group'] ?? 'ux-ui')),
        'accent' => portfolio_clean_color($input['accent'] ?? null, '#0056e0'),
        'background' => portfolio_clean_color($input['background'] ?? null, '#f5f0ff'),
        'featured' => !empty($input['featured']),
        'year' => trim((string) ($input['year'] ?? ($existing['year'] ?? ''))),
        'role' => trim((string) ($input['role'] ?? ($existing['role'] ?? ''))),
        'context' => trim((string) ($input['context'] ?? ($existing['context'] ?? ''))),
        'problem' => trim((string) ($input['problem'] ?? ($existing['problem'] ?? ''))),
        'process' => trim((string) ($input['process'] ?? ($existing['process'] ?? ''))),
        'solution' => trim((string) ($input['solution'] ?? ($existing['solution'] ?? ''))),
        'result' => trim((string) ($input['result'] ?? ($existing['result'] ?? ''))),
        'reflection' => trim((string) ($input['reflection'] ?? ($existing['reflection'] ?? ''))),
    ];
}

function portfolio_find_project(array $projects, string $id): ?array
{
    foreach ($projects as $project) {
        if (($project['id'] ?? '') === $id) {
            return $project;
        }
    }

    return null;
}

function portfolio_validate_project(array $project): array
{
    $errors = [];

    if ($project['title'] === '') {
        $errors[] = 'Informe o titulo do projeto.';
    }

    if ($project['category'] === '') {
        $errors[] = 'Informe a categoria do projeto.';
    }

    if ($project['summary'] === '') {
        $errors[] = 'Informe uma breve descricao.';
    }

    if ($project['url'] !== '#' && !filter_var($project['url'], FILTER_VALIDATE_URL)) {
        $errors[] = 'Use um link valido ou deixe o campo como #.';
    }

    return $errors;
}

function portfolio_upload_project_image(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['path' => null, 'error' => null];
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return ['path' => null, 'error' => 'Nao foi possivel enviar a imagem.'];
    }

    $config = portfolio_config();
    $maxBytes = max(1, (int) ($config['upload_max_mb'] ?? 5)) * 1024 * 1024;

    if (($file['size'] ?? 0) > $maxBytes) {
        return ['path' => null, 'error' => 'A imagem ultrapassa o limite de upload.'];
    }

    $tmpName = (string) ($file['tmp_name'] ?? '');
    $imageInfo = @getimagesize($tmpName);

    if ($imageInfo === false) {
        return ['path' => null, 'error' => 'Envie uma imagem valida.'];
    }

    $mimeToExt = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    $mime = (string) ($imageInfo['mime'] ?? '');
    $ext = $mimeToExt[$mime] ?? null;

    if ($ext === null) {
        return ['path' => null, 'error' => 'Use JPG, PNG, WEBP ou GIF.'];
    }

    if (!is_dir(portfolio_upload_dir())) {
        mkdir(portfolio_upload_dir(), 0775, true);
    }

    $filename = 'project-' . date('Ymd-His') . '-' . substr(bin2hex(random_bytes(4)), 0, 8) . '.' . $ext;
    $destination = portfolio_upload_dir() . '/' . $filename;

    if (!move_uploaded_file($tmpName, $destination)) {
        return ['path' => null, 'error' => 'Nao foi possivel salvar a imagem enviada.'];
    }

    return ['path' => 'assets/projects/' . $filename, 'error' => null];
}
