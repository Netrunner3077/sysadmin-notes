<?php
$escape = static fn (mixed $value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8',
);

$items = [
    [
        'src' => '/img/rack.png',
        'alt' => 'Серверная стойка с оборудованием',
        'title' => 'Серверная стойка 42U',
        'description' => 'В стойке размещают серверы, коммутаторы, систему хранения и блоки питания. Кабели маркируют и укладывают так, чтобы обслуживание одного устройства не отключало соседние.',
        'category' => 'equipment',
        'wide' => false,
    ],
    [
        'src' => '/img/blade.jpg',
        'alt' => 'Лезвийный сервер',
        'title' => 'Лезвийный сервер',
        'description' => 'Лезвийные шасси экономят место и общие блоки питания. Отдельные модули вставляются в корпус и обслуживаются горячей заменой.',
        'category' => 'equipment',
        'wide' => false,
    ],
    [
        'src' => '/img/storage.jpg',
        'alt' => 'Система хранения данных',
        'title' => 'СХД с дисковыми полками',
        'description' => 'Система хранения подключается к серверам по SAN или сети. Диски объединяют в RAID, а данные дополнительно защищают резервными копиями.',
        'category' => 'equipment',
        'wide' => false,
    ],
    [
        'src' => '/img/switch.jpg',
        'alt' => 'Коммутатор',
        'title' => 'Управляемый коммутатор',
        'description' => 'Управляемый коммутатор умеет работать с VLAN, агрегированием каналов и зеркалированием портов. Это базовый элемент офисной сети.',
        'category' => 'equipment',
        'wide' => false,
    ],
    [
        'src' => '/img/topology-star.png',
        'alt' => 'Топология звезда',
        'title' => 'Топология «звезда»',
        'description' => 'Все узлы подключены к центральному коммутатору. Выход из строя одного кабеля не останавливает сеть, но отказ центрального устройства затрагивает всех.',
        'category' => 'topology',
        'wide' => true,
    ],
    [
        'src' => '/img/topology-ring.webp',
        'alt' => 'Топология кольцо',
        'title' => 'Топология «кольцо»',
        'description' => 'Кольцо даёт резервный путь за счёт протоколов STP или ERPS. При обрыве одного сегмента трафик перестраивается по резервному маршруту.',
        'category' => 'topology',
        'wide' => false,
    ],
    [
        'src' => '/img/client-server.png',
        'alt' => 'Схема клиент-сервер',
        'title' => 'Клиент-серверное взаимодействие',
        'description' => 'Клиент отправляет запрос, сервер обрабатывает его и возвращает ответ. Между ними могут находиться балансировщик, прокси и межсетевой экран.',
        'category' => 'topology',
        'wide' => false,
    ],
    [
        'src' => '/img/KSA.jpg',
        'alt' => 'Схема взаимодействия клиента, сервера и сетевого оборудования',
        'title' => 'Инфраструктура целиком',
        'description' => 'Пользователь, рабочая станция, коммутатор, маршрутизатор и сервер образуют цепочку. Диагностика начинается с определения участка, на котором пропадает связь.',
        'category' => 'topology',
        'wide' => false,
    ],
    [
        'src' => '/img/terminal.jpg',
        'alt' => 'Терминал Linux',
        'title' => 'Bash в Linux',
        'description' => 'Терминал остаётся основным инструментом администратора Linux. Здесь выполняются команды, просматриваются логи и запускаются скрипты.',
        'category' => 'interfaces',
        'wide' => false,
    ],
    [
        'src' => '/img/powershell.png',
        'alt' => 'PowerShell',
        'title' => 'PowerShell в Windows',
        'description' => 'PowerShell работает с объектами и передаёт их между командами. Это делает его мощнее классического cmd для автоматизации Windows.',
        'category' => 'interfaces',
        'wide' => false,
    ],
    [
        'src' => '/img/dashboard.jpg',
        'alt' => 'Панель мониторинга',
        'title' => 'Grafana-дашборд',
        'description' => 'Дашборд собирает метрики CPU, памяти, дисков и сети. Хороший мониторинг показывает проблему до того, как её заметят пользователи.',
        'category' => 'interfaces',
        'wide' => false,
    ],
];

$categories = [
    'all' => 'Все',
    'equipment' => 'Оборудование',
    'topology' => 'Схемы и топологии',
    'interfaces' => 'Интерфейсы',
];
?>
<section class="hero">
    <h1 class="hero-title">Галерея</h1>
    <p class="hero-subtitle">
        Оборудование, схемы, интерфейсы и рабочие места системного администратора.
        Нажмите на изображение, чтобы открыть подробное описание.
    </p>
</section>

<section class="section">
    <h2 class="section-title">Визуальная инфраструктура</h2>
    <p class="section-text">
        Фильтруйте снимки по категориям. Каждое изображение открывается в лайтбоксе
        с подробным пояснением, что именно показывает кадр.
    </p>

    <div class="gallery-tabs" data-gallery-tabs hidden>
        <?php foreach ($categories as $key => $label): ?>
            <button class="gallery-tab<?= $key === 'all' ? ' is-active' : '' ?>" type="button"
                data-gallery-filter="<?= $escape($key) ?>"
                aria-pressed="<?= $key === 'all' ? 'true' : 'false' ?>"><?= $escape($label) ?></button>
        <?php endforeach; ?>
    </div>

    <div class="gallery" data-gallery>
        <?php foreach ($items as $item): ?>
            <figure class="gallery-item<?= $item['wide'] ? ' gallery-item-wide' : '' ?>"
                data-category="<?= $escape($item['category']) ?>">
                <button class="gallery-trigger" type="button"
                    data-gallery-open
                    data-src="<?= $escape($item['src']) ?>"
                    data-title="<?= $escape($item['title']) ?>"
                    data-description="<?= $escape($item['description']) ?>">
                    <img src="<?= $escape($item['src']) ?>" alt="<?= $escape($item['alt']) ?>"
                        loading="lazy" decoding="async">
                </button>
                <figcaption class="gallery-caption">
                    <span class="gallery-caption-title"><?= $escape($item['title']) ?></span>
                    <span class="gallery-caption-text"><?= $escape($item['description']) ?></span>
                </figcaption>
            </figure>
        <?php endforeach; ?>
    </div>
</section>

<dialog class="gallery-lightbox" id="gallery-lightbox" aria-labelledby="gallery-lightbox-title">
    <button class="gallery-lightbox-close" type="button" aria-label="Закрыть изображение" data-gallery-close>&times;</button>
    <img class="gallery-lightbox-image" alt="" loading="lazy" decoding="async" data-gallery-image>
    <div class="gallery-lightbox-body">
        <h2 class="gallery-lightbox-title" id="gallery-lightbox-title" data-gallery-title></h2>
        <p class="gallery-lightbox-text" data-gallery-description></p>
    </div>
</dialog>
