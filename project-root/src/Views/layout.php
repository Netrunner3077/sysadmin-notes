<?php

use App\Core\Auth;
use App\Core\View;

$flashes = Auth::flashes();
$pageDescription = $description ?? '';
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if ($pageDescription !== ''): ?>
        <meta name="description" content="<?= htmlspecialchars((string) $pageDescription, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/themes/prism-tomorrow.min.css">
    <link rel="stylesheet" href="/css/main.css">
    <link rel="stylesheet" href="/css/theme-dark.css" id="dark-theme" media="(prefers-color-scheme: dark)">
    <script src="/js/theme.js"></script>
    <script src="/js/navigation.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/prism.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/components/prism-bash.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/components/prism-powershell.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/components/prism-nginx.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/components/prism-yaml.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/components/prism-ini.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/components/prism-sql.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/components/prism-json.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/components/prism-markup-templating.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/components/prism-php.min.js" defer></script>
    <?php foreach ($headScripts ?? [] as $script): ?>
        <script src="<?= htmlspecialchars($script, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" defer></script>
    <?php endforeach; ?>
    <title><?= htmlspecialchars($title ?? 'SysAdmin Notes', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>
</head>

<body>
    <?php View::partial('header'); ?>

    <?php if (!empty($showProgress)): ?>
        <progress class="reading-progress" max="100" value="0" aria-label="Прогресс чтения" data-reading-progress></progress>
    <?php endif; ?>

    <main class="content" id="main-content">
        <?php if (!empty($breadcrumbs)): ?>
            <?php View::partial('breadcrumbs', ['items' => $breadcrumbs]); ?>
        <?php endif; ?>
        <?php View::partial('flashes', ['flashes' => $flashes]); ?>
        <?= $content ?>
    </main>

    <?php View::partial('footer', ['links' => $footerLinks ?? []]); ?>

    <?php foreach ($scripts ?? [] as $script): ?>
        <script src="<?= htmlspecialchars($script, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" defer></script>
    <?php endforeach; ?>
    <script src="/js/animations.js" defer></script>
</body>

</html>
