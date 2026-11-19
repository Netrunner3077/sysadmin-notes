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
                    <li class="footer-item"><a class="footer-link" href="<?= htmlspecialchars($link['url'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"><?= htmlspecialchars($link['label'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="footer-column">
            <h4 class="footer-title">Связь</h4>
            <p class="footer-text">
                Email: <a class="footer-link" href="mailto:admin@example.com">admin@example.com</a>
            </p>
        </div>
        <div class="footer-bottom">
            <p class="copyright">&copy; 2026 SysAdmin Notes. Все права защищены.</p>
        </div>
    </div>
</footer>
