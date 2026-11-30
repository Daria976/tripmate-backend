<?php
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
        'pdf_link' => 'Открыть план маршрута (PDF)'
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
        'pdf_link' => 'Open Itinerary (PDF)'
    ]
];
$t = $dict[$userPrefs['lang']];
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($userPrefs['lang']) ?>">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($t['brand']) ?></title>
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
<body class="<?= htmlspecialchars($userPrefs['theme']) ?>">
<header>
    <div><strong><?= htmlspecialchars($t['brand']) ?></strong></div>
    <nav>
        <a href="index.php?page=trips"><?= $t['nav_trips'] ?></a>
        <a href="index.php?page=create"><?= $t['nav_create'] ?></a>
        <a href="index.php?page=bookings"><?= $t['nav_bookings'] ?></a>
        <a href="index.php?page=profile"><?= $t['nav_profile'] ?></a>
        <a href="/about.html"><?= $t['nav_about'] ?></a>
        <a href="/rules.html"><?= $t['nav_rules'] ?></a>
    </nav>
    <div><?= $t['hello'] ?>, <strong><?= htmlspecialchars($userPrefs['login']) ?></strong></div>
</header>

<main>
    <?php if ($message): ?>
        <div class="alert"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($page === 'trips'): ?>
        <div class="card">
            <form method="GET" style="display:flex; gap:10px;">
                <input type="hidden" name="page" value="trips">
                <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="<?= $t['search_ph'] ?>" style="flex:1;">
                <button type="submit"><?= $t['search_btn'] ?></button>
            </form>
        </div>

        <?php foreach ($trips as $trip): ?>
            <div class="card">
                <span class="badge"><?= htmlspecialchars($trip['origin']) ?> -> <?= htmlspecialchars($trip['destination']) ?></span>
                <span class="badge">Дата: <?= htmlspecialchars($trip['travel_date']) ?></span>
                <span class="badge">Мест: <?= (int)$trip['seats_left'] ?> / <?= (int)$trip['seats_total'] ?></span>
                <h2><?= htmlspecialchars($trip['title']) ?> — <?= number_format($trip['price_share'], 0, ',', ' ') ?> ₽</h2>
                <p><?= htmlspecialchars($trip['description']) ?></p>
                <p><small>Организатор: <?= htmlspecialchars($trip['organizer_login']) ?></small></p>

                <?php if (!empty($trip['pdf_file'])): ?>
                    <p><a href="index.php?page=download&file=<?= urlencode($trip['pdf_file']) ?>" target="_blank"><?= $t['pdf_link'] ?></a></p>
                <?php endif; ?>

                <?php if ((int)$trip['seats_left'] > 0): ?>
                    <form method="POST" style="display:flex; gap:10px; align-items:center;">
                        <input type="hidden" name="trip_id" value="<?= (int)$trip['id'] ?>">
                        <input type="text" name="passenger_name" value="<?= htmlspecialchars($userPrefs['login']) ?>" placeholder="Ваше имя" required>
                        <button type="submit" name="book_trip"><?= $t['book_btn'] ?></button>
                    </form>
                <?php else: ?>
                    <strong>Все места заняты</strong>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

    <?php elseif ($page === 'create'): ?>
        <div class="card">
            <h2>Создать совместную поездку</h2>
            <form method="POST" enctype="multipart/form-data" class="stack">
                <label>Название поездки</label>
                <input type="text" name="title" required placeholder="Например: Поездка в Суздаль">
                <label>Город отправления</label>
                <input type="text" name="origin" required placeholder="Москва">
                <label>Пункт назначения</label>
                <input type="text" name="destination" required placeholder="Суздаль">
                <label>Дата выезда</label>
                <input type="date" name="travel_date" required>
                <label>Количество мест</label>
                <input type="number" name="seats_total" min="1" max="12" value="3" required>
                <label>Доля расходов с человека (₽)</label>
                <input type="number" name="price_share" min="0" step="50" value="1500" required>
                <label>Описание поездки</label>
                <textarea name="description" rows="3"></textarea>
                <label>План маршрута (PDF, необязательно)</label>
                <input type="file" name="route_pdf" accept="application/pdf">
                <button type="submit" name="create_trip">Опубликовать поездку</button>
            </form>
        </div>

    <?php elseif ($page === 'bookings'): ?>
        <div class="card">
            <h2>Список бронирований</h2>
            <table>
                <tr><th>ID</th><th>Попутчик</th><th>Поездка</th><th>Маршрут</th><th>Дата</th><th>Мест</th></tr>
                <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td><?= (int)$b['id'] ?></td>
                        <td><?= htmlspecialchars($b['passenger_name']) ?></td>
                        <td><?= htmlspecialchars($b['title']) ?></td>
                        <td><?= htmlspecialchars($b['origin']) ?> -> <?= htmlspecialchars($b['destination']) ?></td>
                        <td><?= htmlspecialchars($b['travel_date']) ?></td>
                        <td><?= (int)$b['seats_booked'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

    <?php elseif ($page === 'profile'): ?>
        <div class="card">
            <h2>Персонализация интерфейса (сессия в MySQL)</h2>
            <form method="POST" class="stack">
                <label>Логин пользователя</label>
                <input type="text" name="login" value="<?= htmlspecialchars($userPrefs['login']) ?>" required>
                <label>Тема оформления</label>
                <select name="theme">
                    <option value="light" <?= $userPrefs['theme'] === 'light' ? 'selected' : '' ?>>Светлая (Light)</option>
                    <option value="dark" <?= $userPrefs['theme'] === 'dark' ? 'selected' : '' ?>>Темная (Dark)</option>
                    <option value="colorblind" <?= $userPrefs['theme'] === 'colorblind' ? 'selected' : '' ?>>Высококонтрастная (Цветовая слепота)</option>
                </select>
                <label>Язык интерфейса</label>
                <select name="lang">
                    <option value="ru" <?= $userPrefs['lang'] === 'ru' ? 'selected' : '' ?>>Русский</option>
                    <option value="en" <?= $userPrefs['lang'] === 'en' ? 'selected' : '' ?>>English</option>
                </select>
                <button type="submit" name="save_profile">Сохранить настройки</button>
            </form>
        </div>
    <?php endif; ?>
</main>
</body>
</html>