<?php use App\Core\View; ?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/main.css">
    <link rel="stylesheet" href="/css/theme-dark.css" id="dark-theme" media="(prefers-color-scheme: dark)">
    <script src="/js/theme.js"></script>
    <script src="/js/navigation.js" defer></script>
    <?php foreach ($headScripts ?? [] as $script): ?>
        <script src="<?= htmlspecialchars($script, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" defer></script>
    <?php endforeach; ?>
    <title><?= htmlspecialchars($title ?? 'SysAdmin Notes', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>
</head>

<body>
    <?php View::partial('header'); ?>

    <main class="content">
        <?php if (!empty($breadcrumbs)): ?>
            <?php View::partial('breadcrumbs', ['items' => $breadcrumbs]); ?>
        <?php endif; ?>
        <?= $content ?>
    </main>

    <?php View::partial('footer', ['links' => $footerLinks ?? []]); ?>

    <?php foreach ($scripts ?? [] as $script): ?>
        <script src="<?= htmlspecialchars($script, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" defer></script>
    <?php endforeach; ?>
    <script src="/js/animations.js" defer></script>
</body>

</html>
