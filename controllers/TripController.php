<?php
require_once __DIR__ . '/../models/TripModel.php';

class TripController {
    private TripModel $model;

    public function __construct() {
        $this->model = new TripModel();
    }

    public function handleRequest(): void {
        $page = $_GET['page'] ?? 'trips';
        $message = '';

        // Выдача PDF-файла маршрута пользователю
        if ($page === 'download' && isset($_GET['file'])) {
            $file = basename($_GET['file']);
            $path = __DIR__ . '/../uploads/' . $file;
            if (file_exists($path) && strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'pdf') {
                header('Content-Type: application/pdf');
                header('Content-Disposition: inline; filename="' . $file . '"');
                readfile($path);
                exit;
            }
            http_response_code(404);
            exit('Файл маршрута не найден');
        }

        // Сохранение параметров персонализации в БД-сессию
        if (isset($_POST['save_profile'])) {
            $_SESSION['login'] = trim($_POST['login']) ?: 'Гость';
            $_SESSION['theme'] = in_array($_POST['theme'], ['light', 'dark', 'colorblind']) ? $_POST['theme'] : 'light';
            $_SESSION['lang']  = in_array($_POST['lang'], ['ru', 'en']) ? $_POST['lang'] : 'ru';
            $message = 'Настройки профиля сохранены в сессии БД.';
        }

        // Создание новой поездки + загрузка PDF-программы маршрута
        if (isset($_POST['create_trip'])) {
            $pdfName = null;
            if (!empty($_FILES['route_pdf']['name']) && $_FILES['route_pdf']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['route_pdf']['name'], PATHINFO_EXTENSION));
                if ($ext === 'pdf') {
                    $safeName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['route_pdf']['name']));
                    if (move_uploaded_file($_FILES['route_pdf']['tmp_name'], __DIR__ . '/../uploads/' . $safeName)) {
                        $pdfName = $safeName;
                    }
                } else {
                    $message = 'Ошибка: план маршрута должен быть в формате PDF.';
                }
            }

            if ($message === '') {
                $this->model->create([
                    'organizer_id' => 1,
                    'title'        => trim($_POST['title']),
                    'origin'       => trim($_POST['origin']),
                    'destination'  => trim($_POST['destination']),
                    'travel_date'  => $_POST['travel_date'],
                    'seats_total'  => (int)$_POST['seats_total'],
                    'price_share'  => (float)$_POST['price_share'],
                    'description'  => trim($_POST['description']),
                    'pdf_file'     => $pdfName
                ]);
                header('Location: index.php?page=trips&created=1');
                exit;
            }
        }

        // Бронирование места в поездке
        if (isset($_POST['book_trip'])) {
            $tripId = (int)$_POST['trip_id'];
            $passenger = trim($_POST['passenger_name']) ?: ($_SESSION['login'] ?? 'Попутчик');
            $ok = $this->model->bookSeat($tripId, $passenger, 1);
            $message = $ok ? 'Место успешно забронировано!' : 'Свободных мест не осталось.';
        }

        if (isset($_GET['created'])) {
            $message = 'Поездка успешно опубликована!';
        }

        $search   = trim($_GET['q'] ?? '');
        $trips    = $this->model->getAll($search);
        $bookings = $this->model->getBookings();

        $userPrefs = [
            'login' => $_SESSION['login'] ?? 'Гость',
            'theme' => $_SESSION['theme'] ?? 'light',
            'lang'  => $_SESSION['lang'] ?? 'ru'
        ];

        header("Content-Type: text/html; charset=UTF-8");
        require __DIR__ . '/../views/layout.php';
    }
}