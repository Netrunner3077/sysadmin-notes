<aside class="toc" aria-label="Оглавление страницы">
    <div class="toc-header">
        <h2 class="toc-title" id="toc-title">Содержание</h2>
        <button class="toc-close" type="button" aria-label="Закрыть оглавление" hidden>&times;</button>
    </div>
    <nav class="toc-nav" aria-labelledby="toc-title">
        <ol class="toc-list">
            <?php foreach ($items as $item): ?>
                <li class="toc-item"><a class="toc-link" href="#<?= htmlspecialchars($item['id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"><?= htmlspecialchars($item['label'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></a></li>
            <?php endforeach; ?>
        </ol>
    </nav>
</aside>
