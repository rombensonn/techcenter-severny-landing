<?php
declare(strict_types=1);

$siteName = 'Техцентр Северный';
$mapUrl = 'https://yandex.ru/maps/-/CPTVrDoF';
$mapWidgetUrl = 'https://yandex.ru/map-widget/v1/?ll=37.741951%2C55.454793&mode=search&oid=64608288339&ol=biz&z=16';
$isStaticExport = getenv('STATIC_EXPORT') === '1';
$privacyUrl = $isStaticExport ? 'privacy.html' : 'privacy.php';
$phonePrimary = '+7 (985) 522-30-20';
$phoneSecondary = '+7 (926) 130-69-96';
$host = $_SERVER['HTTP_HOST'] ?? '';
$path = strtok($_SERVER['REQUEST_URI'] ?? '/index.php', '?') ?: '/index.php';
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$canonical = $host !== '' ? $scheme . '://' . $host . $path : '';

$serviceGroups = [
    [
        'title' => 'ТО и регулярное обслуживание',
        'when' => 'Подходит, когда пора заменить масло, фильтры, свечи или пройти плановое обслуживание.',
        'items' => ['Замена масла', 'Фильтры', 'Свечи', 'Технические жидкости', 'Полное сервисное обслуживание'],
    ],
    [
        'title' => 'Диагностика и электрика',
        'when' => 'Если горит ошибка, машина плохо заводится, пропадает питание или нужна установка оборудования.',
        'items' => ['Компьютерная диагностика', 'Ремонт автоэлектрики', 'Ремонт автоэлектроники', 'Ремонт стартеров и генераторов', 'Установка парктроника', 'Сигнализация'],
    ],
    [
        'title' => 'Ходовая, рулевое и тормоза',
        'when' => 'Когда есть стук, скрип, вибрация, тянет руль, неравномерно стирается резина или тормоза стали мягкими.',
        'items' => ['Ремонт ходовой части', 'Ремонт тормозной системы', 'Ремонт рулевых реек', 'Ремонт амортизаторов', 'Развал-схождение'],
    ],
    [
        'title' => 'Двигатель, КПП и топливная система',
        'when' => 'Для задач по двигателю, коробке передач, форсункам и топливной системе после уточнения симптомов.',
        'items' => ['Ремонт двигателя', 'Ремонт ГБЦ', 'Ремонт КПП', 'Ремонт АКПП', 'Чистка форсунок', 'Промывка инжектора', 'Ремонт форсунок', 'Ремонт топливной системы'],
    ],
    [
        'title' => 'Системы автомобиля',
        'when' => 'Если не холодит кондиционер, есть вопросы по выхлопу, радиатору, кардану или нужны сварочные работы.',
        'items' => ['Заправка и ремонт автокондиционера', 'Ремонт выхлопной системы', 'Ремонт авторадиаторов', 'Ремонт карданных валов', 'Сварочные работы'],
    ],
    [
        'title' => 'Колеса, кузовной уход и мойка',
        'when' => 'Когда нужно переобуть колеса, заказать выездной шиномонтаж, утилизировать шины, помыть или отполировать авто.',
        'items' => ['Шиномонтаж', 'Выездной шиномонтаж', 'Утилизация шин', 'Полировка', 'Мойка'],
    ],
];

$reviews = [
    ['text' => 'Сделали быстро, меняли масло, фильтра, тормозные колодки, диагностика', 'author' => 'Виктория Белоцкая', 'date' => '19 мая 2025'],
    ['text' => 'Качественно проделанная работа, в срок, и не дорого', 'author' => 'Натали Матвеева', 'date' => '9 августа 2025'],
    ['text' => 'Остались делать машину до победного', 'author' => "Kamil' Abzikai", 'date' => '27 ноября 2025'],
    ['text' => 'Оформлено все с чеками', 'author' => 'Светлана Р', 'date' => '24 ноября 2023'],
    ['text' => 'Грамотные механики и в целом весь персонал', 'author' => 'Виталий Горпинич', 'date' => '25 апреля 2024'],
    ['text' => 'Распечатали всю свою работу и рекомендации', 'author' => 'Владимир Карачевцев', 'date' => '12 июля 2022'],
    ['text' => 'Не навязывают лишнего', 'author' => 'Ольга Н.', 'date' => '26 февраля 2025'],
    ['text' => 'Позвонил, записался, приехал, сделали', 'author' => 'Владимир Шевченко', 'date' => '4 ноября 2024'],
];

$jsonLd = [
    '@context' => 'https://schema.org',
    '@type' => 'AutoRepair',
    'name' => $siteName,
    'address' => [
        '@type' => 'PostalAddress',
        'addressLocality' => 'Домодедово',
        'streetAddress' => 'микрорайон Северный, уч5',
        'addressCountry' => 'RU',
    ],
    'telephone' => [$phonePrimary, $phoneSecondary],
    'openingHours' => 'Mo-Su 09:00-21:00',
    'aggregateRating' => [
        '@type' => 'AggregateRating',
        'ratingValue' => '4.7',
        'ratingCount' => '473',
        'reviewCount' => '171',
    ],
    'priceRange' => 'Нормочас от 1200 ₽',
    'sameAs' => $mapUrl,
    'areaServed' => 'Домодедово, микрорайон Северный',
];

if ($canonical !== '') {
    $jsonLd['url'] = $canonical;
}
?>
<!doctype html>
<html lang="ru"<?= $isStaticExport ? ' data-static-preview="true"' : '' ?>>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Автосервис в Домодедово, мкр. Северный — Техцентр Северный</title>
    <meta name="description" content="Техцентр Северный в Домодедово: диагностика, ТО, ремонт, шиномонтаж, сход-развал и мойка. Ежедневно 09:00–21:00, предварительная запись.">
    <meta property="og:title" content="Автосервис в Домодедово, мкр. Северный — Техцентр Северный">
    <meta property="og:description" content="Диагностика, ТО, ремонт, шиномонтаж, сход-развал и мойка. Рейтинг 4,7 на Яндекс.Картах, ежедневно 09:00–21:00.">
    <meta property="og:type" content="website">
    <?php if ($canonical !== ''): ?>
        <meta property="og:url" content="<?= htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') ?>">
        <link rel="canonical" href="<?= htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
    <script type="application/ld+json"><?= json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?></script>
    <script src="assets/js/app.js" defer></script>
</head>
<body>
    <svg class="svg-sprite" aria-hidden="true" focusable="false">
        <symbol id="icon-phone" viewBox="0 0 24 24"><path d="M6.6 10.8c1.5 3 3.6 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1.1-.3 1.2.4 2.4.6 3.7.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.7 21 3 13.3 3 3.8c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.7.1.4 0 .8-.3 1.1l-2.2 2.2Z"/></symbol>
        <symbol id="icon-calendar" viewBox="0 0 24 24"><path d="M7 2v3M17 2v3M4 8h16M6 5h12c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H6c-1.1 0-2-.9-2-2V7c0-1.1.9-2 2-2Z"/></symbol>
        <symbol id="icon-route" viewBox="0 0 24 24"><path d="M5 18a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM19 12a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM8 15h3c2.2 0 4-1.8 4-4v-1"/></symbol>
        <symbol id="icon-star" viewBox="0 0 24 24"><path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z"/></symbol>
        <symbol id="icon-clock" viewBox="0 0 24 24"><path d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18ZM12 7v5l3 2"/></symbol>
        <symbol id="icon-map" viewBox="0 0 24 24"><path d="M12 21s7-4.6 7-11a7 7 0 1 0-14 0c0 6.4 7 11 7 11ZM12 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/></symbol>
        <symbol id="icon-wrench" viewBox="0 0 24 24"><path d="M21 7.5a6.5 6.5 0 0 1-8.6 6.2l-7.2 7.2-3-3 7.2-7.2A6.5 6.5 0 0 1 15.5 2L12 5.5 14.5 8 18 4.5c1.8.7 3 1.7 3 3Z"/></symbol>
        <symbol id="icon-shield" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10ZM9 12l2 2 4-4"/></symbol>
        <symbol id="icon-car" viewBox="0 0 24 24"><path d="M5 16h14M7 16v2M17 16v2M6 12l1.5-4.5C7.8 6.6 8.6 6 9.5 6h5c.9 0 1.7.6 2 1.5L18 12M4 12h16v4H4v-4Z"/></symbol>
        <symbol id="icon-check" viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"/></symbol>
    </svg>

    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="#top" aria-label="Техцентр Северный, перейти к началу">
                <span class="brand-mark"><svg><use href="#icon-wrench"></use></svg></span>
                <span>
                    <strong>Техцентр Северный</strong>
                    <small>Автосервис в Домодедово, мкр. Северный</small>
                </span>
            </a>

            <nav class="desktop-nav" aria-label="Основная навигация">
                <a href="#services">Услуги</a>
                <a href="#trust">Отзывы</a>
                <a href="#contacts">Контакты</a>
            </nav>

            <div class="header-actions">
                <a class="phone-link" href="tel:+79855223020"><?= htmlspecialchars($phonePrimary, ENT_QUOTES, 'UTF-8') ?></a>
                <a class="btn btn-secondary" href="tel:+79855223020"><svg class="icon"><use href="#icon-phone"></use></svg>Позвонить</a>
                <a class="btn btn-primary" href="#lead-form"><svg class="icon"><use href="#icon-calendar"></use></svg>Записаться</a>
            </div>
        </div>
    </header>

    <main id="top">
        <section class="hero section">
            <div class="container hero-grid">
                <div class="hero-copy">
                    <p class="eyebrow">Техцентр Северный</p>
                    <h1>Автосервис в микрорайоне Северный, Домодедово</h1>
                    <p class="hero-text">Диагностика, ТО, ремонт, шиномонтаж, сход-развал и мойка. Ежедневно 09:00–21:00, лучше заранее позвонить и записаться, чтобы не ехать зря.</p>

                    <div class="hero-actions">
                        <a class="btn btn-primary btn-large" href="tel:+79855223020"><svg class="icon"><use href="#icon-phone"></use></svg>Позвонить в сервис</a>
                        <a class="btn btn-secondary btn-large" href="#lead-form"><svg class="icon"><use href="#icon-calendar"></use></svg>Оставить заявку</a>
                        <a class="btn btn-ghost btn-large" href="<?= htmlspecialchars($mapUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener"><svg class="icon"><use href="#icon-route"></use></svg>Построить маршрут</a>
                    </div>

                    <p class="cta-note">Перед работами уточните ориентир по стоимости и срокам. Точная стоимость зависит от диагностики и конкретной задачи.</p>
                </div>

                <aside class="hero-panel hero-quick-panel" aria-label="Быстрая заявка">
                    <div class="panel-label">Быстрая заявка</div>
                    <h2>Уточнить запись</h2>
                    <p>Оставьте телефон и тему. Менеджер свяжется, уточнит задачу и ориентир по времени.</p>
                    <form class="quick-lead-form" action="api/lead.php" method="post" data-lead-form data-compact-form novalidate>
                        <div class="form-row">
                            <label for="quick-phone">Телефон</label>
                            <input id="quick-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="+7 (___) ___-__-__" required>
                        </div>
                        <div class="form-row">
                            <label for="quick-service">Что нужно?</label>
                            <input id="quick-service" name="service" placeholder="Например: диагностика, ТО, шиномонтаж" required>
                        </div>
                        <label class="checkbox-row compact-consent">
                            <input type="checkbox" name="consent" value="1" required>
                            <span>Согласен на обработку данных</span>
                        </label>
                        <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
                        <input type="hidden" name="page_url" data-page-url>
                        <input type="hidden" name="referrer" data-referrer>
                        <input type="hidden" name="utm_source" data-utm="utm_source">
                        <input type="hidden" name="utm_medium" data-utm="utm_medium">
                        <input type="hidden" name="utm_campaign" data-utm="utm_campaign">
                        <input type="hidden" name="utm_content" data-utm="utm_content">
                        <input type="hidden" name="utm_term" data-utm="utm_term">
                        <button class="btn btn-primary submit-button" type="submit" data-submit-text="Отправить">
                            <svg class="icon"><use href="#icon-calendar"></use></svg>
                            <span>Отправить</span>
                        </button>
                        <div class="form-status" data-form-status role="status" aria-live="polite"></div>
                    </form>
                </aside>
            </div>
        </section>

        <section class="section section-muted" id="process-clarity">
            <div class="container">
                <div class="section-intro-grid">
                    <div class="section-heading section-heading-left">
                        <p class="eyebrow">Сначала понятно, потом ремонт</p>
                        <h2>Как снижаем риск переплаты и несогласованных работ</h2>
                        <p>Без абсолютных обещаний: задача сайта честно объяснить порядок, чтобы вы заранее понимали, какие вопросы стоит уточнить.</p>
                    </div>
                    <figure class="visual-frame">
                        <picture>
                            <source srcset="assets/img/diagnostics-process.webp" type="image/webp">
                            <img src="assets/img/diagnostics-process.png" alt="Тематическое изображение диагностики автомобиля перед ремонтом" loading="lazy" width="1536" height="1024">
                        </picture>
                    </figure>
                </div>
                <div class="steps-grid">
                    <article class="step-card">
                        <span>1</span>
                        <h3>Вы описываете задачу</h3>
                        <p>Можно назвать услугу или просто симптом: стук, ошибка, вибрация, кондиционер не холодит.</p>
                    </article>
                    <article class="step-card">
                        <span>2</span>
                        <h3>Мастер уточняет детали</h3>
                        <p>По телефону или в заявке можно заранее обсудить автомобиль, удобное время и первый ориентир.</p>
                    </article>
                    <article class="step-card">
                        <span>3</span>
                        <h3>После осмотра объясняют работы</h3>
                        <p>Найденные неисправности нужно объяснить простыми словами и согласовать до выполнения.</p>
                    </article>
                    <article class="step-card">
                        <span>4</span>
                        <h3>Допработы согласуются отдельно</h3>
                        <p>Если в процессе выявится новое, это отдельный разговор до выполнения работ.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="section" id="symptoms">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">Не знаете точную услугу?</p>
                    <h2>Что беспокоит в машине?</h2>
                    <p>Нажмите на подходящий вариант: тема подставится в заявку, а форма станет ближе.</p>
                </div>
                <div class="symptom-grid">
                    <button type="button" class="symptom-card" data-service="Стук, скрип или вибрация: нужна диагностика ходовой" data-form-title="Записаться: диагностика ходовой">
                        <svg class="icon"><use href="#icon-car"></use></svg>
                        <span>Стук, скрип, вибрация</span>
                    </button>
                    <button type="button" class="symptom-card" data-service="Горит ошибка: нужна компьютерная диагностика" data-form-title="Записаться: компьютерная диагностика">
                        <svg class="icon"><use href="#icon-wrench"></use></svg>
                        <span>Горит ошибка</span>
                    </button>
                    <button type="button" class="symptom-card" data-service="Плохо заводится: нужна диагностика электрики или стартера" data-form-title="Записаться: диагностика запуска">
                        <svg class="icon"><use href="#icon-shield"></use></svg>
                        <span>Плохо заводится</span>
                    </button>
                    <button type="button" class="symptom-card" data-service="Тянет руль или ест резину: нужен сход-развал или диагностика ходовой" data-form-title="Записаться: сход-развал">
                        <svg class="icon"><use href="#icon-route"></use></svg>
                        <span>Тянет руль / ест резину</span>
                    </button>
                    <button type="button" class="symptom-card" data-service="Пора ТО, замена масла или фильтров" data-form-title="Записаться: ТО и замена масла">
                        <svg class="icon"><use href="#icon-check"></use></svg>
                        <span>Пора ТО / масло</span>
                    </button>
                    <button type="button" class="symptom-card" data-service="Нужно переобуть колеса или сделать шиномонтаж" data-form-title="Записаться: шиномонтаж">
                        <svg class="icon"><use href="#icon-calendar"></use></svg>
                        <span>Переобуть колеса</span>
                    </button>
                    <button type="button" class="symptom-card" data-service="Кондиционер не холодит: заправка или ремонт автокондиционера" data-form-title="Записаться: автокондиционер">
                        <svg class="icon"><use href="#icon-wrench"></use></svg>
                        <span>Не холодит кондиционер</span>
                    </button>
                    <button type="button" class="symptom-card" data-service="Нужна мойка автомобиля" data-form-title="Записаться: мойка">
                        <svg class="icon"><use href="#icon-car"></use></svg>
                        <span>Нужна мойка</span>
                    </button>
                </div>
            </div>
        </section>

        <section class="section section-muted" id="services">
            <div class="container">
                <div class="section-intro-grid section-intro-grid-reverse">
                    <figure class="visual-frame visual-frame-wide">
                        <picture>
                            <source srcset="assets/img/tire-alignment-wash.webp" type="image/webp">
                            <img src="assets/img/tire-alignment-wash.png" alt="Тематическое изображение шиномонтажа, сход-развала и мойки" loading="lazy" width="1536" height="1024">
                        </picture>
                    </figure>
                    <div class="section-heading section-heading-left">
                        <p class="eyebrow">Услуги</p>
                        <h2>Каталог по понятным группам</h2>
                        <p>Нормочас — от 1200 ₽. Точный ориентир зависит от автомобиля, диагностики и конкретной работы.</p>
                    </div>
                </div>
                <div class="services-grid">
                    <?php foreach ($serviceGroups as $group): ?>
                        <article class="service-card">
                            <h3><?= htmlspecialchars($group['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p><?= htmlspecialchars($group['when'], ENT_QUOTES, 'UTF-8') ?></p>
                            <ul>
                                <?php foreach ($group['items'] as $item): ?>
                                    <li><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="button" class="link-button" data-service="<?= htmlspecialchars($group['title'], ENT_QUOTES, 'UTF-8') ?>" data-form-title="Уточнить стоимость: <?= htmlspecialchars($group['title'], ENT_QUOTES, 'UTF-8') ?>">
                                Уточнить стоимость
                            </button>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section" id="brands">
            <div class="container split-section">
                <div>
                    <p class="eyebrow">Марки автомобилей</p>
                    <h2>Работают с популярными легковыми, импортными и коммерческими авто</h2>
                    <p>По конкретной модели и работе лучше уточнить по телефону: это честнее, чем обещать обслуживание редкой задачи без деталей.</p>
                </div>
                <div class="brand-list" aria-label="Марки автомобилей">
                    <span>Chevrolet</span><span>Ford</span><span>Lexus</span><span>ВАЗ</span><span>BMW</span><span>Audi</span><span>Citroen</span><span>Daewoo</span><span>Honda</span><span>Kia</span><span>Hyundai</span><span>Renault</span><span>Mazda</span><span>Mercedes-Benz</span><span>Mitsubishi</span><span>Nissan</span><span>Opel</span><span>Peugeot</span><span>Skoda</span><span>SsangYong</span><span>Subaru</span><span>Suzuki</span><span>Toyota</span><span>Volkswagen</span><span>Volvo</span>
                </div>
            </div>
        </section>

        <section class="section section-dark" id="trust">
            <div class="container trust-grid">
                <div class="section-heading section-heading-left">
                    <p class="eyebrow">Факты вместо громких обещаний</p>
                    <h2>Почему сервису можно дать шанс</h2>
                    <p>Данные ниже взяты из карточки и отзывов. Формулировки осторожные, потому что опыт клиентов бывает разным.</p>
                    <a class="btn btn-light" href="<?= htmlspecialchars($mapUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener"><svg class="icon"><use href="#icon-star"></use></svg>Открыть отзывы на Яндекс.Картах</a>
                </div>
                <div class="trust-stats">
                    <div><strong>4,7</strong><span>рейтинг на Яндекс.Картах</span></div>
                    <div><strong>473</strong><span>оценки</span></div>
                    <div><strong>171</strong><span>отзыв</span></div>
                    <div><strong>до 21:00</strong><span>ежедневный график</span></div>
                </div>
                <div class="trust-notes">
                    <p>В отзывах часто отмечают ТО, замену масла, диагностику, автоэлектрику, ходовую, шиномонтаж и сход-развал.</p>
                    <p>Клиенты упоминают мастеров, электрика, приемщиков Павла и Сергея, а также опыт постоянного обслуживания 2–10 лет.</p>
                    <p>Есть тревожные темы про согласование суммы, запись и результат по отдельным работам, поэтому на сайте отдельно объяснен порядок согласования.</p>
                </div>
            </div>
        </section>

        <section class="section reviews-section" id="reviews">
            <div class="container reviews-shell">
                <div class="reviews-lead">
                    <div class="section-heading section-heading-left">
                        <p class="eyebrow">Отзывы</p>
                        <h2>Что клиенты уже отмечали в Яндекс.Картах</h2>
                        <p>Показываем только короткие цитаты из входных данных. Отдельную звездность отзывов не добавляем: ее нет в исходных фактах.</p>
                    </div>
                    <div class="reviews-rating-card" aria-label="Рейтинг на Яндекс.Картах">
                        <span>Яндекс.Карты</span>
                        <strong>4,7</strong>
                        <p>473 оценки<br>171 отзыв</p>
                    </div>
                </div>
                <div class="reviews-grid">
                    <?php foreach ($reviews as $review): ?>
                        <figure class="review-card">
                            <blockquote>«<?= htmlspecialchars($review['text'], ENT_QUOTES, 'UTF-8') ?>»</blockquote>
                            <figcaption>
                                <span><?= htmlspecialchars($review['author'], ENT_QUOTES, 'UTF-8') ?></span>
                                <span><?= htmlspecialchars($review['date'], ENT_QUOTES, 'UTF-8') ?></span>
                            </figcaption>
                        </figure>
                    <?php endforeach; ?>
                </div>
                <div class="section-action reviews-action">
                    <a class="btn btn-secondary" href="<?= htmlspecialchars($mapUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener"><svg class="icon"><use href="#icon-star"></use></svg>Смотреть все отзывы на Яндекс.Картах</a>
                </div>
            </div>
        </section>

        <section class="section section-muted" id="repair-flow">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">Как проходит запись и ремонт</p>
                    <h2>Путь от заявки до выдачи автомобиля</h2>
                </div>
                <ol class="timeline">
                    <li><span>1</span><p>Оставьте заявку или позвоните.</p></li>
                    <li><span>2</span><p>Опишите автомобиль, симптом и удобное время.</p></li>
                    <li><span>3</span><p>Приезжайте по записи.</p></li>
                    <li><span>4</span><p>После осмотра получите объяснение работ и ориентир по стоимости.</p></li>
                    <li><span>5</span><p>Согласуйте работы до выполнения.</p></li>
                    <li><span>6</span><p>Заберите автомобиль и получите рекомендации.</p></li>
                </ol>
            </div>
        </section>

        <section class="section form-section" id="lead-form">
            <div class="container form-grid">
                <div class="form-copy">
                    <p class="eyebrow">Заявка</p>
                    <h2 id="form-title">Записаться в техцентр</h2>
                    <p>Оставьте телефон и коротко опишите задачу. Менеджер свяжется, уточнит детали, ориентир по времени и стоимости.</p>
                    <div class="contact-short">
                        <a href="tel:+79855223020"><svg class="icon"><use href="#icon-phone"></use></svg><?= htmlspecialchars($phonePrimary, ENT_QUOTES, 'UTF-8') ?></a>
                        <a href="tel:+79261306996"><svg class="icon"><use href="#icon-phone"></use></svg><?= htmlspecialchars($phoneSecondary, ENT_QUOTES, 'UTF-8') ?></a>
                    </div>
                </div>

                <form class="lead-form" action="api/lead.php" method="post" data-lead-form novalidate>
                    <div class="form-row">
                        <label for="name">Имя</label>
                        <input id="name" name="name" autocomplete="name" placeholder="Как к вам обращаться">
                    </div>
                    <div class="form-row">
                        <label for="phone">Телефон <span aria-hidden="true">*</span></label>
                        <input id="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="+7 (___) ___-__-__" required aria-describedby="phone-help">
                        <small id="phone-help">Нужен только для связи по заявке.</small>
                    </div>
                    <div class="form-row">
                        <label for="car">Марка и модель авто</label>
                        <input id="car" name="car" autocomplete="off" placeholder="Например: Kia Rio">
                    </div>
                    <div class="form-row">
                        <label for="service">Услуга или симптом <span aria-hidden="true">*</span></label>
                        <input id="service" name="service" required placeholder="Например: горит ошибка, нужна диагностика">
                    </div>
                    <div class="form-row">
                        <label for="preferred_time">Удобное время или дата</label>
                        <input id="preferred_time" name="preferred_time" placeholder="Например: сегодня после 18:00">
                    </div>
                    <div class="form-row">
                        <label for="comment">Комментарий</label>
                        <textarea id="comment" name="comment" rows="4" placeholder="Что уже проверяли, что слышно или когда проявляется проблема"></textarea>
                    </div>

                    <label class="checkbox-row">
                        <input type="checkbox" name="consent" value="1" required>
                        <span>Согласен на обработку персональных данных для связи по заявке. <a href="<?= htmlspecialchars($privacyUrl, ENT_QUOTES, 'UTF-8') ?>">Политика</a></span>
                    </label>

                    <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <input type="hidden" name="page_url" data-page-url>
                    <input type="hidden" name="referrer" data-referrer>
                    <input type="hidden" name="utm_source" data-utm="utm_source">
                    <input type="hidden" name="utm_medium" data-utm="utm_medium">
                    <input type="hidden" name="utm_campaign" data-utm="utm_campaign">
                    <input type="hidden" name="utm_content" data-utm="utm_content">
                    <input type="hidden" name="utm_term" data-utm="utm_term">

                    <button class="btn btn-primary btn-large submit-button" type="submit" data-submit-text="Записаться в техцентр">
                        <svg class="icon"><use href="#icon-calendar"></use></svg>
                        <span>Записаться в техцентр</span>
                    </button>
                    <p class="form-microcopy">Менеджер свяжется, уточнит задачу, ориентир по времени и стоимости. Дополнительные работы согласуются отдельно.</p>
                    <div class="form-status" data-form-status role="status" aria-live="polite"></div>
                </form>
            </div>
        </section>

        <section class="section section-muted" id="faq">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">FAQ</p>
                    <h2>Коротко о практичных вопросах</h2>
                </div>
                <div class="faq-list">
                    <details>
                        <summary>Можно ли приехать без записи?</summary>
                        <p>Предварительная запись есть, лучше позвонить заранее: так проще не ехать зря и уточнить задачу.</p>
                    </details>
                    <details>
                        <summary>Как узнать стоимость до ремонта?</summary>
                        <p>Точная стоимость зависит от диагностики и конкретной работы. Общий ориентир: нормочас от 1200 ₽.</p>
                    </details>
                    <details>
                        <summary>Что если после диагностики найдутся дополнительные работы?</summary>
                        <p>Дополнительные работы нужно согласовать перед выполнением. Это стоит отдельно проговорить при записи и приемке.</p>
                    </details>
                    <details>
                        <summary>Делаете ли сход-развал?</summary>
                        <p>Да, развал-схождение указан среди услуг. Для спорных симптомов лучше заранее описать задачу и проверить результат при выдаче авто.</p>
                    </details>
                    <details>
                        <summary>Можно ли заказать запчасти на месте?</summary>
                        <p>В отзывах клиенты упоминают возможность заказать запчасти на месте. Детали лучше уточнить по телефону.</p>
                    </details>
                    <details>
                        <summary>Какие марки обслуживаете?</summary>
                        <p>Указаны отечественные, европейские, японские, корейские, китайские, легковые, импортные и коммерческие автомобили. По конкретной модели и работе лучше уточнить по телефону.</p>
                    </details>
                    <details>
                        <summary>Как оплатить?</summary>
                        <p>В карточке указаны наличные, карта, электронные деньги, банковский перевод, предоплата и постоплата.</p>
                    </details>
                    <details>
                        <summary>Есть ли мойка и ожидание?</summary>
                        <p>Среди особенностей указаны мойка, парковка и Wi-Fi. В отзывах также упоминают ожидание и возможность перекусить или выпить кофе рядом/на месте.</p>
                    </details>
                    <details>
                        <summary>До скольки работаете?</summary>
                        <p>Ежедневно с 09:00 до 21:00.</p>
                    </details>
                </div>
            </div>
        </section>

        <section class="section contacts" id="contacts">
            <div class="container contacts-grid">
                <div>
                    <p class="eyebrow">Контакты и маршрут</p>
                    <h2>Домодедово, микрорайон Северный, уч5</h2>
                    <p>Сервис работает ежедневно 09:00–21:00. Перед поездкой лучше позвонить и уточнить запись.</p>
                    <div class="contact-actions">
                        <a class="btn btn-primary" href="tel:+79855223020"><svg class="icon"><use href="#icon-phone"></use></svg><?= htmlspecialchars($phonePrimary, ENT_QUOTES, 'UTF-8') ?></a>
                        <a class="btn btn-secondary" href="tel:+79261306996"><svg class="icon"><use href="#icon-phone"></use></svg><?= htmlspecialchars($phoneSecondary, ENT_QUOTES, 'UTF-8') ?></a>
                        <a class="btn btn-ghost" href="<?= htmlspecialchars($mapUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener"><svg class="icon"><use href="#icon-route"></use></svg>Построить маршрут</a>
                    </div>
                </div>
                <div class="map-panel" aria-label="Яндекс Карта с точкой Техцентра Северный">
                    <iframe
                        src="<?= htmlspecialchars($mapWidgetUrl, ENT_QUOTES, 'UTF-8') ?>"
                        title="Яндекс Карта: Техцентр Северный, Домодедово, микрорайон Северный, уч5"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen>
                    </iframe>
                    <div class="map-panel__bar">
                        <span>Домодедово, мкр. Северный, уч5</span>
                        <a class="map-panel__link" href="<?= htmlspecialchars($mapUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Открыть в Яндекс.Картах</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <p>© <?= date('Y') ?> <?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?>. Автосервис / техцентр / шиномонтаж / мойка.</p>
            <a href="<?= htmlspecialchars($privacyUrl, ENT_QUOTES, 'UTF-8') ?>">Политика обработки персональных данных</a>
        </div>
    </footer>

    <nav class="mobile-bar" aria-label="Быстрые действия">
        <a href="tel:+79855223020"><svg class="icon"><use href="#icon-phone"></use></svg><span>Позвонить</span></a>
        <a href="#lead-form"><svg class="icon"><use href="#icon-calendar"></use></svg><span>Записаться</span></a>
        <a href="<?= htmlspecialchars($mapUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener"><svg class="icon"><use href="#icon-route"></use></svg><span>Маршрут</span></a>
    </nav>
</body>
</html>
