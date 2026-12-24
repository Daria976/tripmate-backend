<?php
$lang = $_SESSION['lang'] ?? 'ru';

$i18n = [
    'ru' => [
        'search_title'     => 'Поиск поездок',
        'book_btn'         => 'Забронировать место',
        'create_trip'      => 'Создать поездку',
        'field_title'      => 'Название поездки',
        'field_origin'     => 'Пункт отправления',
        'field_dest'       => 'Пункт назначения',
        'field_departure'  => 'Дата и время отправления',
        'field_capacity'   => 'Количество мест (вместимость)',
        'field_route_pdf'  => 'Файл маршрута (PDF)',
        'submit_create'    => 'Опубликовать поездку',
    ],
    'en' => [
        'search_title'     => 'Search trips',
        'book_btn'         => 'Book a seat',
        'create_trip'      => 'Create trip',
        'field_title'      => 'Trip title',
        'field_origin'     => 'Departure point',
        'field_dest'       => 'Destination point',
        'field_departure'  => 'Departure date and time',
        'field_capacity'   => 'Available seats (capacity)',
        'field_route_pdf'  => 'Route file (PDF)',
        'submit_create'    => 'Publish trip',
    ],
];

$t = $i18n[$lang] ?? $i18n['ru'];
?>

<!-- Фрагмент формы создания поездки -->
<h3><?= htmlspecialchars($t['create_trip'], ENT_QUOTES, 'UTF-8') ?></h3>
<form method="POST" enctype="multipart/form-data">
    <label><?= htmlspecialchars($t['field_title'], ENT_QUOTES, 'UTF-8') ?></label>
    <input type="text" name="title" required>

    <label><?= htmlspecialchars($t['field_origin'], ENT_QUOTES, 'UTF-8') ?></label>
    <input type="text" name="origin" required>

    <label><?= htmlspecialchars($t['field_dest'], ENT_QUOTES, 'UTF-8') ?></label>
    <input type="text" name="destination" required>

    <label><?= htmlspecialchars($t['field_departure'], ENT_QUOTES, 'UTF-8') ?></label>
    <input type="datetime-local" name="departure_at" required>

    <label><?= htmlspecialchars($t['field_capacity'], ENT_QUOTES, 'UTF-8') ?></label>
    <input type="number" name="capacity" min="1" value="4" required>

    <label><?= htmlspecialchars($t['field_route_pdf'], ENT_QUOTES, 'UTF-8') ?></label>
    <input type="file" name="route_pdf" accept="application/pdf">

    <button type="submit" name="create_trip">
        <?= htmlspecialchars($t['submit_create'], ENT_QUOTES, 'UTF-8') ?>
    </button>
</form>