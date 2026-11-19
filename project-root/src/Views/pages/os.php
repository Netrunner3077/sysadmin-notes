<section class="hero">
    <h1 class="hero-title" id="chapter-title">Windows и Linux изнутри</h1>
    <p class="hero-subtitle">
        Архитектура, файловые системы, ядро и оболочки двух главных операционных
        систем. Глава 2 учебного курса.
    </p>
</section>

<button class="toc-toggle-btn" type="button" aria-controls="toc-drawer" aria-expanded="false" hidden>
    <span class="toc-toggle-icon" aria-hidden="true">☰</span>
    Содержание
</button>

<div class="chapter-layout">
    <?php \App\Core\View::partial('toc', ['items' => $toc]); ?>

    <article class="chapter-content" aria-labelledby="chapter-title">
        <section class="section" id="architecture" tabindex="-1">
            <h2 class="section-title">Архитектура операционных систем</h2>
            <p class="section-text">
                И Windows, и Linux построены по схожей схеме: <strong>ядро</strong> (kernel) общается
                с оборудованием, а <strong>пользовательские приложения</strong> работают через системные вызовы.
                Различия — в деталях.
            </p>

            <div class="cards">
                <article class="card">
                    <h3 class="card-title">Ядро</h3>
                    <p class="card-text">
                        В Linux — монолитное ядро с модулями. В Windows — гибридное,
                        с подсистемами (Win32, POSIX, WSL).
                    </p>
                </article>
                <article class="card">
                    <h3 class="card-title">Драйверы</h3>
                    <p class="card-text">
                        Linux: модули ядра (<code>.ko</code>). Windows: <code>.sys</code>-файлы,
                        подписанные Microsoft.
                    </p>
                </article>
                <article class="card">
                    <h3 class="card-title">Оболочки</h3>
                    <p class="card-text">
                        Linux: bash, zsh, fish. Windows: cmd, PowerShell,
                        Windows Terminal.
                    </p>
                </article>
            </div>
        </section>

        <section class="section section-alt" id="filesystems" tabindex="-1">
            <h2 class="section-title">Файловые системы</h2>
            <p class="section-text">
                От файловой системы зависит производительность диска, надёжность и удобство
                работы с данными. Вот основные варианты.
            </p>

            <div class="table-scroll" role="region" aria-label="Файловые системы" tabindex="0">
                <table class="compare-table">
                    <thead>
                        <tr>
                            <th scope="col" class="th-feature">ФС</th>
                            <th scope="col" class="th-windows">Платформа</th>
                            <th scope="col" class="th-linux">Особенности</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="td-feature">NTFS</td>
                            <td>Windows</td>
                            <td>Журналирование, права доступа, шифрование</td>
                        </tr>
                        <tr>
                            <td class="td-feature">FAT32</td>
                            <td>Обе</td>
                            <td>Совместимость, но лимит файла 4 ГБ</td>
                        </tr>
                        <tr>
                            <td class="td-feature">ext4</td>
                            <td>Linux</td>
                            <td>Журналирование, стабильность, гибкость</td>
                        </tr>
                        <tr>
                            <td class="td-feature">XFS</td>
                            <td>Linux</td>
                            <td>Высокая производительность на больших объёмах</td>
                        </tr>
                        <tr>
                            <td class="td-feature">Btrfs / ZFS</td>
                            <td>Linux</td>
                            <td>Снапшоты, контрольные суммы, RAID</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="section" id="hierarchy" tabindex="-1">
            <h2 class="section-title">Файловая иерархия</h2>
            <p class="section-text">
                Windows использует буквы дисков (<code>C:\</code>), Linux — единое дерево,
                начинающееся с <code>/</code>. Это одно из ключевых отличий, к которому
                привыкаешь не сразу.
            </p>

            <h3 class="subsection-title">Структура каталогов в Linux</h3>
            <ul class="osi-list">
                <li class="osi-item"><span class="osi-num">/</span> Корень файловой системы</li>
                <li class="osi-item"><span class="osi-num">/etc</span> Конфигурационные файлы</li>
                <li class="osi-item"><span class="osi-num">/home</span> Домашние каталоги пользователей</li>
                <li class="osi-item"><span class="osi-num">/var</span> Переменные данные (логи, очереди)</li>
                <li class="osi-item"><span class="osi-num">/usr</span> Пользовательские программы</li>
                <li class="osi-item"><span class="osi-num">/tmp</span> Временные файлы</li>
                <li class="osi-item"><span class="osi-num">/opt</span> Дополнительное ПО</li>
            </ul>

            <h3 class="subsection-title">Ключевые каталоги Windows</h3>
            <ul class="osi-list">
                <li class="osi-item"><span class="osi-num">C:\</span> Системный диск</li>
                <li class="osi-item"><span class="osi-num">C:\Windows</span> Системные файлы ОС</li>
                <li class="osi-item"><span class="osi-num">C:\Program Files</span> Установленные программы</li>
                <li class="osi-item"><span class="osi-num">C:\Users</span> Профили пользователей</li>
                <li class="osi-item"><span class="osi-num">C:\Temp</span> Временные файлы</li>
            </ul>
        </section>

        <section class="section section-alt" id="package-managers" tabindex="-1">
            <h2 class="section-title">Пакетные менеджеры</h2>
            <p class="section-text">
                Установка и обновление программ &mdash; ежедневная задача администратора.
                В Linux для этого исторически служат пакетные менеджеры, в Windows аналог
                появился относительно недавно.
            </p>

            <div class="cards">
                <article class="card">
                    <h3 class="card-title">apt / dnf / pacman</h3>
                    <p class="card-text">
                        Пакетные менеджеры Debian/Ubuntu, Fedora/RHEL и Arch.
                        Установка: <code>sudo apt install nginx</code>.
                    </p>
                </article>
                <article class="card">
                    <h3 class="card-title">winget / Chocolatey</h3>
                    <p class="card-text">
                        Современные менеджеры пакетов для Windows. Работают
                        из командной строки и PowerShell.
                    </p>
                </article>
                <article class="card">
                    <h3 class="card-title">Snap / Flatpak</h3>
                    <p class="card-text">
                        Универсальные форматы для Linux с изоляцией приложений.
                        Удобны для GUI-программ.
                    </p>
                </article>
            </div>

            <blockquote class="quote">
                &laquo;Не важно, в какой ОС вы работаете &mdash; важно понимать, что делает каждая команда.
                Синтаксис приходит с практикой.&raquo;
            </blockquote>
        </section>

        <section class="section">
            <h2 class="section-title">Навигация по главам</h2>
            <div class="chapter-nav">
                <a class="chapter-link chapter-link-prev" href="/intro">
                    <span class="chapter-label">&larr; Предыдущая глава</span>
                    <span class="chapter-title">Введение в профессию</span>
                </a>
                <a class="chapter-link chapter-link-next" href="/networks">
                    <span class="chapter-label">Следующая глава &rarr;</span>
                    <span class="chapter-title">Сети и протоколы</span>
                </a>
            </div>
        </section>
    </article>
</div>

<dialog class="toc-drawer" id="toc-drawer" aria-labelledby="toc-title"></dialog>
