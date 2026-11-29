<section class="hero" id="intro">
    <h1 class="hero-title" id="chapter-title">Инструменты, сети и безопасность</h1>
    <p class="hero-subtitle">
        Продолжение заметок о системном администрировании Windows &amp; Linux.
        Здесь &mdash; про то, чем сисадмин работает каждый день и как защищает инфраструктуру.
    </p>
    <a class="btn btn-primary" href="#tools">Начать изучение</a>
</section>

<button class="toc-toggle-btn" type="button" aria-controls="toc-drawer" aria-expanded="false" hidden>
    <span class="toc-toggle-icon" aria-hidden="true">☰</span>
    Содержание
</button>

<div class="chapter-layout">
    <?php \App\Core\View::partial('toc', ['items' => $toc]); ?>

    <article class="chapter-content" aria-labelledby="chapter-title">
        <section class="section" id="tools" tabindex="-1">
            <h2 class="section-title">Инструменты администратора</h2>
            <p class="section-text">
                Независимо от того, работаете вы с <strong>Windows</strong> или <strong>Linux</strong>,
                набор базовых инструментов во многом пересекается. Одни помогают диагностировать сеть,
                другие &mdash; управлять процессами, третьи &mdash; следить за состоянием дисков.
            </p>

            <div class="cards">
                <article class="card">
                    <h3 class="card-title">Диагностика сети</h3>
                    <p class="card-text">
                        <code>ping</code>, <code>tracert</code> / <code>traceroute</code>,
                        <code>nslookup</code>, <code>netstat</code> &mdash; минимальный набор для проверки
                        связи и поиска проблем.
                    </p>
                </article>

                <article class="card">
                    <h3 class="card-title">Мониторинг системы</h3>
                    <p class="card-text">
                        В Windows &mdash; <code>Task Manager</code> и <code>Performance Monitor</code>.
                        В Linux &mdash; <code>top</code>, <code>htop</code>, <code>vmstat</code>, <code>iostat</code>.
                    </p>
                </article>

                <article class="card">
                    <h3 class="card-title">Работа с файлами</h3>
                    <p class="card-text">
                        <code>cp</code>, <code>mv</code>, <code>rsync</code> в Linux;
                        <code>robocopy</code>, <code>xcopy</code> в Windows.
                        Автоматизация рутины &mdash; половина успеха.
                    </p>
                </article>
            </div>

            <h3 class="subsection-title">Что важно освоить в первую очередь</h3>
            <ol class="skills-list">
                <li class="skills-item">Читать логи: <code>journalctl</code>, <code>Event Viewer</code>.</li>
                <li class="skills-item">Управлять пользователями и правами.</li>
                <li class="skills-item">Планировать задачи: <code>cron</code>, <code>Task Scheduler</code>.</li>
                <li class="skills-item">Работать с SSH и удалённым доступом.</li>
                <li class="skills-item">Писать простые скрипты на <code>bash</code> и <code>PowerShell</code>.</li>
            </ol>
        </section>

        <section class="section section-alt" id="networks" tabindex="-1">
            <h2 class="section-title">Сети: база, без которой никуда</h2>
            <p class="section-text">
                Сеть &mdash; это кровеносная система инфраструктуры. Даже идеально настроенный сервер
                бесполезен, если к нему нет доступа. Понимание модели OSI и стека TCP/IP &mdash;
                не &laquo;теория ради теории&raquo;, а рабочий инструмент.
            </p>

            <h3 class="subsection-title">Уровни модели OSI (кратко)</h3>
            <ul class="osi-list">
                <li class="osi-item"><span class="osi-num">7</span> Прикладной &mdash; HTTP, DNS, SMTP</li>
                <li class="osi-item"><span class="osi-num">6</span> Представления &mdash; шифрование, сжатие</li>
                <li class="osi-item"><span class="osi-num">5</span> Сеансовый &mdash; установка сессий</li>
                <li class="osi-item"><span class="osi-num">4</span> Транспортный &mdash; TCP, UDP</li>
                <li class="osi-item"><span class="osi-num">3</span> Сетевой &mdash; IP, ICMP, маршрутизация</li>
                <li class="osi-item"><span class="osi-num">2</span> Канальный &mdash; Ethernet, MAC</li>
                <li class="osi-item"><span class="osi-num">1</span> Физический &mdash; кабели, сигналы</li>
            </ul>

            <blockquote class="quote">
                &laquo;Не понимаешь, на каком уровне проблема &mdash; начинай снизу.
                Кабель, потом интерфейс, потом маршрут, потом приложение.&raquo;
            </blockquote>
        </section>

        <section class="section" id="security" tabindex="-1">
            <h2 class="section-title">Безопасность</h2>
            <p class="section-text">
                Безопасность &mdash; это не один инструмент, а <em>процесс</em>. Политики, обновления,
                резервные копии и мониторинг работают только вместе.
            </p>

            <h3 class="subsection-title">Базовые принципы</h3>
            <div class="table-scroll" role="region" aria-label="Базовые принципы" tabindex="0">
                <table class="compare-table">
                    <thead>
                        <tr>
                            <th scope="col" class="th-feature">Принцип</th>
                            <th scope="col" class="th-windows">Windows</th>
                            <th scope="col" class="th-linux">Linux</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="td-feature">Обновления</td>
                            <td>Windows Update / WSUS</td>
                            <td>apt / dnf / yum</td>
                        </tr>
                        <tr>
                            <td class="td-feature">Файрвол</td>
                            <td>Windows Defender Firewall</td>
                            <td>iptables / nftables / ufw</td>
                        </tr>
                        <tr>
                            <td class="td-feature">Аутентификация</td>
                            <td>Active Directory, Kerberos</td>
                            <td>LDAP, PAM, SSH-ключи</td>
                        </tr>
                        <tr>
                            <td class="td-feature">Логи</td>
                            <td>Event Viewer</td>
                            <td>syslog, journalctl</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <h3 class="subsection-title">Правило трёх копий (3-2-1)</h3>
            <ul class="backup-list">
                <li class="backup-item"><strong>3</strong> копии данных</li>
                <li class="backup-item"><strong>2</strong> разных носителя</li>
                <li class="backup-item"><strong>1</strong> копия &mdash; вне офиса</li>
            </ul>
        </section>

        <section class="section section-alt" id="practice" tabindex="-1">
            <h2 class="section-title">Практическое задание</h2>
            <p class="section-text">
                Ниже &mdash; блок кода с примером скрипта резервного копирования на <code>bash</code>.
                Стилизуй его так, чтобы он визуально отличался от обычного текста.
            </p>

            <pre class="code-block"><code>#!/bin/bash
# Простой бэкап каталога /etc
DATE=$(date +%F)
tar -czf /backup/etc-$DATE.tar.gz /etc
echo "Резервная копия создана: /backup/etc-$DATE.tar.gz"</code></pre>

            <h3 class="subsection-title">Ссылки на документацию</h3>
            <ul class="links-list">
                <li class="links-item">
                    <a class="doc-link" target="_blank" href="https://learn.microsoft.com/ru-ru/windows-server/">
                        Документация Windows Server
                    </a>
                </li>
                <li class="links-item">
                    <a class="doc-link" target="_blank" href="https://ubuntu.com/server/docs">
                        Ubuntu Server Documentation
                    </a>
                </li>
                <li class="links-item">
                    <a class="doc-link" target="_blank" href="https://www.debian.org/doc/">
                        Debian Administrator's Handbook
                    </a>
                </li>
            </ul>

            <p class="note">
                <ins>Совет:</ins> не бойтесь ломать свою тестовую лабораторию.
                Снапшот в виртуальной машине &mdash; и вы снова в строю.
            </p>
        </section>

        <section class="section">
            <h2 class="section-title">Навигация по главам</h2>
            <div class="chapter-nav">
                <a class="chapter-link chapter-link-prev" href="/networks">
                    <span class="chapter-label">&larr; Предыдущая глава</span>
                    <span class="chapter-title">Сети и протоколы</span>
                </a>
                <a class="chapter-link chapter-link-next" href="/security">
                    <span class="chapter-label">Следующая глава &rarr;</span>
                    <span class="chapter-title">Информационная безопасность</span>
                </a>
            </div>
        </section>
    </article>
</div>

<dialog class="toc-drawer" id="toc-drawer" aria-labelledby="toc-title"></dialog>
