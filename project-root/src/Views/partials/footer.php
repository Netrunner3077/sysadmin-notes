<?php
$escape = static fn (mixed $value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8',
);
?>
<footer class="site-footer" id="contacts">
    <div class="container footer-grid">
        <div class="footer-column">
            <h4 class="footer-title">О проекте</h4>
            <p class="footer-text">
                Учебные заметки по системному администрированию.
                Материалы предоставлены в образовательных целях.
            </p>
        </div>
        <div class="footer-column">
            <h4 class="footer-title">Разделы</h4>
            <ul class="footer-list">
                <?php foreach ($links as $link): ?>
                    <li class="footer-item"><a class="footer-link" href="<?= $escape($link['url']) ?>"><?= $escape($link['label']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="footer-column">
            <h4 class="footer-title">Связь</h4>
            <p class="footer-text">
                Email: <a class="footer-link" href="mailto:admin@example.com">admin@example.com</a>
            </p>
            <p class="footer-text"><a class="footer-link" href="/sitemap.xml">Карта сайта</a></p>
        </div>
        <div class="footer-bottom">
            <p class="copyright">&copy; 2026 SysAdmin Notes. Все права защищены.</p>
        </div>
    </div>
</footer>
