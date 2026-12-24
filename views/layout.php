<?php
$userPrefs = [
    'login' => $userPrefs['login'] ?? ($_SESSION['login'] ?? 'Гость'),
    'theme' => in_array($userPrefs['theme'] ?? ($_SESSION['theme'] ?? 'light'), ['light', 'dark', 'colorblind'], true)
        ? ($userPrefs['theme'] ?? ($_SESSION['theme'] ?? 'light'))
        : 'light',
    'lang'  => in_array($userPrefs['lang'] ?? ($_SESSION['lang'] ?? 'ru'), ['ru', 'en'], true)
        ? ($userPrefs['lang'] ?? ($_SESSION['lang'] ?? 'ru'))
        : 'ru',
];

$page = $page ?? 'trips';
$search = $search ?? '';
$message = $message ?? '';
$trips = $trips ?? [];
$bookings = $bookings ?? [];

$dict = [
    'ru' => [
        'brand' => 'TripMate — Совместные путешествия',
        'nav_trips' => 'Поездки',
        'nav_create' => 'Создать поездку',
        'nav_bookings' => 'Бронирования',
        'nav_profile' => 'Профиль',
        'nav_about' => 'О сервисе',
        'nav_rules' => 'Правила',
        'hello' => 'Привет',
        'search_ph' => 'Поиск по городу или маршруту...',
        'search_btn' => 'Найти',
        'book_btn' => 'Забронировать место',
        'pdf_link' => 'Открыть план маршрута (PDF)',
        'date_label' => 'Дата',
        'seats_label' => 'Мест',
        'organizer_label' => 'Организатор',
        'passenger_ph' => 'Ваше имя',
        'no_seats' => 'Все места заняты',
        'create_heading' => 'Создать совместную поездку',
        'field_title' => 'Название поездки',
        'field_title_ph' => 'Например: Поездка в Суздаль',
        'field_origin' => 'Город отправления',
        'field_origin_ph' => 'Москва',
        'field_destination' => 'Пункт назначения',
        'field_destination_ph' => 'Суздаль',
        'field_travel_date' => 'Дата выезда',
        'field_seats_total' => 'Количество мест',
        'field_price_share' => 'Доля расходов с человека (₽)',
        'field_description' => 'Описание поездки',
        'field_route_pdf' => 'План маршрута (PDF, необязательно)',
        'submit_create' => 'Опубликовать поездку',
        'bookings_heading' => 'Список бронирований',
        'th_id' => 'ID',
        'th_passenger' => 'Попутчик',
        'th_trip' => 'Поездка',
        'th_route' => 'Маршрут',
        'th_date' => 'Дата',
        'th_seats' => 'Мест',
        'profile_heading' => 'Персонализация интерфейса (сессия в MySQL)',
        'label_login' => 'Логин пользователя',
        'label_theme' => 'Тема оформления',
        'theme_light' => 'Светлая (Light)',
        'theme_dark' => 'Темная (Dark)',
        'theme_colorblind' => 'Высококонтрастная (Цветовая слепота)',
        'label_lang' => 'Язык интерфейса',
        'save_profile' => 'Сохранить настройки',
    ],
    'en' => [
        'brand' => 'TripMate — Shared Travel Service',
        'nav_trips' => 'Trips',
        'nav_create' => 'Create Trip',
        'nav_bookings' => 'Bookings',
        'nav_profile' => 'Profile',
        'nav_about' => 'About',
        'nav_rules' => 'Rules',
        'hello' => 'Hello',
        'search_ph' => 'Search by city or route...',
        'search_btn' => 'Search',
        'book_btn' => 'Book a Seat',
        'pdf_link' => 'Open Itinerary (PDF)',
        'date_label' => 'Date',
        'seats_label' => 'Seats',
        'organizer_label' => 'Organizer',
        'passenger_ph' => 'Your name',
        'no_seats' => 'No seats available',
        'create_heading' => 'Create a Shared Trip',
        'field_title' => 'Trip title',
        'field_title_ph' => 'Example: Trip to Suzdal',
        'field_origin' => 'Departure city',
        'field_origin_ph' => 'Moscow',
        'field_destination' => 'Destination',
        'field_destination_ph' => 'Suzdal',
        'field_travel_date' => 'Departure date',
        'field_seats_total' => 'Total seats',
        'field_price_share' => 'Cost share per person (₽)',
        'field_description' => 'Trip description',
        'field_route_pdf' => 'Route plan (PDF, optional)',
        'submit_create' => 'Publish trip',
        'bookings_heading' => 'Bookings List',
        'th_id' => 'ID',
        'th_passenger' => 'Passenger',
        'th_trip' => 'Trip',
        'th_route' => 'Route',
        'th_date' => 'Date',
        'th_seats' => 'Seats',
        'profile_heading' => 'Interface Personalization (MySQL session)',
        'label_login' => 'Username',
        'label_theme' => 'Theme',
        'theme_light' => 'Light',
        'theme_dark' => 'Dark',
        'theme_colorblind' => 'High contrast (Colorblind)',
        'label_lang' => 'Interface language',
        'save_profile' => 'Save settings',
    ],
];
$t = $dict[$userPrefs['lang']];
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($userPrefs['lang'], ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($t['brand'], ENT_QUOTES, 'UTF-8') ?></title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; margin: 0; padding: 0; line-height: 1.5; }
        header { padding: 16px 32px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        nav a { margin-right: 16px; text-decoration: none; font-weight: 600; }
        main { max-width: 960px; margin: 28px auto; padding: 0 20px; }
        .card { padding: 20px; border-radius: 10px; margin-bottom: 18px; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 99px; font-size: 0.85em; font-weight: 600; }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-weight: 600; }
        input, select, textarea, button { padding: 9px 12px; border-radius: 6px; font-size: 14px; }
        form.stack input, form.stack select, form.stack textarea { width: 100%; margin: 6px 0 14px; }
        button { cursor: pointer; border: none; font-weight: 600; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #cbd5e1; }

        /* Светлая тема */
        body.light { background: #f1f5f9; color: #0f172a; }
        body.light header { background: #0284c7; color: #fff; }
        body.light nav a { color: #e0f2fe; }
        body.light .card { background: #fff; box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
        body.light .badge { background: #e0f2fe; color: #0369a1; }
        body.light .alert { background: #dcfce7; color: #166534; }
        body.light button { background: #0284c7; color: #fff; }

        /* Темная тема */
        body.dark { background: #0f172a; color: #f8fafc; }
        body.dark header { background: #1e293b; color: #fff; border-bottom: 1px solid #334155; }
        body.dark nav a { color: #38bdf8; }
        body.dark .card { background: #1e293b; border: 1px solid #334155; }
        body.dark .badge { background: #0c4a6e; color: #7dd3fc; }
        body.dark .alert { background: #064e3b; color: #a7f3d0; }
        body.dark input, body.dark select, body.dark textarea { background: #0f172a; color: #f8fafc; border: 1px solid #475569; }
        body.dark button { background: #0ea5e9; color: #0f172a; }

        /* Тема для людей с цветовой слепотой (высокий контраст) */
        body.colorblind { background: #fff; color: #000; font-weight: 600; }
        body.colorblind header { background: #000; color: #ff0; border-bottom: 4px solid #ff0; }
        body.colorblind nav a { color: #ff0; text-decoration: underline; }
        body.colorblind .card { background: #fff; border: 3px solid #000; }
        body.colorblind .badge { background: #ff0; color: #000; border: 2px solid #000; }
        body.colorblind .alert { background: #ff0; color: #000; border: 2px solid #000; }
        body.colorblind button { background: #000; color: #ff0; border: 2px solid #000; }
    </style>
</head>
<body class="<?= htmlspecialchars($userPrefs['theme'], ENT_QUOTES, 'UTF-8') ?>">
<header>
    <div><strong><?= htmlspecialchars($t['brand'], ENT_QUOTES, 'UTF-8') ?></strong></div>
    <nav>
        <a href="index.php?page=trips"><?= htmlspecialchars($t['nav_trips'], ENT_QUOTES, 'UTF-8') ?></a>
        <a href="index.php?page=create"><?= htmlspecialchars($t['nav_create'], ENT_QUOTES, 'UTF-8') ?></a>
        <a href="index.php?page=bookings"><?= htmlspecialchars($t['nav_bookings'], ENT_QUOTES, 'UTF-8') ?></a>
        <a href="index.php?page=profile"><?= htmlspecialchars($t['nav_profile'], ENT_QUOTES, 'UTF-8') ?></a>
        <a href="/about.html"><?= htmlspecialchars($t['nav_about'], ENT_QUOTES, 'UTF-8') ?></a>
        <a href="/rules.html"><?= htmlspecialchars($t['nav_rules'], ENT_QUOTES, 'UTF-8') ?></a>
    </nav>
    <div><?= htmlspecialchars($t['hello'], ENT_QUOTES, 'UTF-8') ?>, <strong><?= htmlspecialchars($userPrefs['login'], ENT_QUOTES, 'UTF-8') ?></strong></div>
</header>

<main>
    <?php if ($message): ?>
        <div class="alert"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if ($page === 'trips'): ?>
        <div class="card">
            <form method="GET" style="display:flex; gap:10px;">
                <input type="hidden" name="page" value="trips">
                <input type="text" name="q" value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>" placeholder="<?= htmlspecialchars($t['search_ph'], ENT_QUOTES, 'UTF-8') ?>" style="flex:1;">
                <button type="submit"><?= htmlspecialchars($t['search_btn'], ENT_QUOTES, 'UTF-8') ?></button>
            </form>
        </div>

        <?php foreach ($trips as $trip): ?>
            <div class="card">
                <span class="badge"><?= htmlspecialchars((string)$trip['origin'], ENT_QUOTES, 'UTF-8') ?> -> <?= htmlspecialchars((string)$trip['destination'], ENT_QUOTES, 'UTF-8') ?></span>
                <span class="badge"><?= htmlspecialchars($t['date_label'], ENT_QUOTES, 'UTF-8') ?>: <?= htmlspecialchars((string)$trip['travel_date'], ENT_QUOTES, 'UTF-8') ?></span>
                <span class="badge"><?= htmlspecialchars($t['seats_label'], ENT_QUOTES, 'UTF-8') ?>: <?= (int)$trip['seats_left'] ?> / <?= (int)$trip['seats_total'] ?></span>
                <h2><?= htmlspecialchars((string)$trip['title'], ENT_QUOTES, 'UTF-8') ?> — <?= number_format((float)$trip['price_share'], 0, ',', ' ') ?> ₽</h2>
                <p><?= htmlspecialchars((string)$trip['description'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php $organizer = $trip['organizer_login'] ?? $trip['organizer_name'] ?? ('#' . (int)($trip['organizer_id'] ?? 0)); ?>
                <p><small><?= htmlspecialchars($t['organizer_label'], ENT_QUOTES, 'UTF-8') ?>: <?= htmlspecialchars((string)$organizer, ENT_QUOTES, 'UTF-8') ?></small></p>

                <?php if (!empty($trip['pdf_file'])): ?>
                    <p><a href="index.php?page=download&file=<?= urlencode((string)$trip['pdf_file']) ?>" target="_blank"><?= htmlspecialchars($t['pdf_link'], ENT_QUOTES, 'UTF-8') ?></a></p>
                <?php endif; ?>

                <?php if ((int)$trip['seats_left'] > 0): ?>
                    <form method="POST" style="display:flex; gap:10px; align-items:center;">
                        <input type="hidden" name="trip_id" value="<?= (int)$trip['id'] ?>">
                        <input type="text" name="passenger_name" value="<?= htmlspecialchars($userPrefs['login'], ENT_QUOTES, 'UTF-8') ?>" placeholder="<?= htmlspecialchars($t['passenger_ph'], ENT_QUOTES, 'UTF-8') ?>" required>
                        <button type="submit" name="book_trip"><?= htmlspecialchars($t['book_btn'], ENT_QUOTES, 'UTF-8') ?></button>
                    </form>
                <?php else: ?>
                    <strong><?= htmlspecialchars($t['no_seats'], ENT_QUOTES, 'UTF-8') ?></strong>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

    <?php elseif ($page === 'create'): ?>
        <div class="card">
            <h2><?= htmlspecialchars($t['create_heading'], ENT_QUOTES, 'UTF-8') ?></h2>
            <form method="POST" enctype="multipart/form-data" class="stack">
                <label><?= htmlspecialchars($t['field_title'], ENT_QUOTES, 'UTF-8') ?></label>
                <input type="text" name="title" required placeholder="<?= htmlspecialchars($t['field_title_ph'], ENT_QUOTES, 'UTF-8') ?>">
                <label><?= htmlspecialchars($t['field_origin'], ENT_QUOTES, 'UTF-8') ?></label>
                <input type="text" name="origin" required placeholder="<?= htmlspecialchars($t['field_origin_ph'], ENT_QUOTES, 'UTF-8') ?>">
                <label><?= htmlspecialchars($t['field_destination'], ENT_QUOTES, 'UTF-8') ?></label>
                <input type="text" name="destination" required placeholder="<?= htmlspecialchars($t['field_destination_ph'], ENT_QUOTES, 'UTF-8') ?>">
                <label><?= htmlspecialchars($t['field_travel_date'], ENT_QUOTES, 'UTF-8') ?></label>
                <input type="date" name="travel_date" required>
                <label><?= htmlspecialchars($t['field_seats_total'], ENT_QUOTES, 'UTF-8') ?></label>
                <input type="number" name="seats_total" min="1" max="12" value="3" required>
                <label><?= htmlspecialchars($t['field_price_share'], ENT_QUOTES, 'UTF-8') ?></label>
                <input type="number" name="price_share" min="0" step="50" value="1500" required>
                <label><?= htmlspecialchars($t['field_description'], ENT_QUOTES, 'UTF-8') ?></label>
                <textarea name="description" rows="3"></textarea>
                <label><?= htmlspecialchars($t['field_route_pdf'], ENT_QUOTES, 'UTF-8') ?></label>
                <input type="file" name="route_pdf" accept="application/pdf">
                <button type="submit" name="create_trip"><?= htmlspecialchars($t['submit_create'], ENT_QUOTES, 'UTF-8') ?></button>
            </form>
        </div>

    <?php elseif ($page === 'bookings'): ?>
        <div class="card">
            <h2><?= htmlspecialchars($t['bookings_heading'], ENT_QUOTES, 'UTF-8') ?></h2>
            <table>
                <tr>
                    <th><?= htmlspecialchars($t['th_id'], ENT_QUOTES, 'UTF-8') ?></th>
                    <th><?= htmlspecialchars($t['th_passenger'], ENT_QUOTES, 'UTF-8') ?></th>
                    <th><?= htmlspecialchars($t['th_trip'], ENT_QUOTES, 'UTF-8') ?></th>
                    <th><?= htmlspecialchars($t['th_route'], ENT_QUOTES, 'UTF-8') ?></th>
                    <th><?= htmlspecialchars($t['th_date'], ENT_QUOTES, 'UTF-8') ?></th>
                    <th><?= htmlspecialchars($t['th_seats'], ENT_QUOTES, 'UTF-8') ?></th>
                </tr>
                <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td><?= (int)$b['id'] ?></td>
                        <td><?= htmlspecialchars((string)$b['passenger_name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string)$b['title'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string)$b['origin'], ENT_QUOTES, 'UTF-8') ?> -> <?= htmlspecialchars((string)$b['destination'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string)$b['travel_date'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= (int)$b['seats_booked'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

    <?php elseif ($page === 'profile'): ?>
        <div class="card">
            <h2><?= htmlspecialchars($t['profile_heading'], ENT_QUOTES, 'UTF-8') ?></h2>
            <form method="POST" class="stack">
                <label><?= htmlspecialchars($t['label_login'], ENT_QUOTES, 'UTF-8') ?></label>
                <input type="text" name="login" value="<?= htmlspecialchars($userPrefs['login'], ENT_QUOTES, 'UTF-8') ?>" required>
                <label><?= htmlspecialchars($t['label_theme'], ENT_QUOTES, 'UTF-8') ?></label>
                <select name="theme">
                    <option value="light" <?= $userPrefs['theme'] === 'light' ? 'selected' : '' ?>><?= htmlspecialchars($t['theme_light'], ENT_QUOTES, 'UTF-8') ?></option>
                    <option value="dark" <?= $userPrefs['theme'] === 'dark' ? 'selected' : '' ?>><?= htmlspecialchars($t['theme_dark'], ENT_QUOTES, 'UTF-8') ?></option>
                    <option value="colorblind" <?= $userPrefs['theme'] === 'colorblind' ? 'selected' : '' ?>><?= htmlspecialchars($t['theme_colorblind'], ENT_QUOTES, 'UTF-8') ?></option>
                </select>
                <label><?= htmlspecialchars($t['label_lang'], ENT_QUOTES, 'UTF-8') ?></label>
                <select name="lang">
                    <option value="ru" <?= $userPrefs['lang'] === 'ru' ? 'selected' : '' ?>>Русский</option>
                    <option value="en" <?= $userPrefs['lang'] === 'en' ? 'selected' : '' ?>>English</option>
                </select>
                <button type="submit" name="save_profile"><?= htmlspecialchars($t['save_profile'], ENT_QUOTES, 'UTF-8') ?></button>
            </form>
        </div>
    <?php endif; ?>
</main>
</body>
</html>