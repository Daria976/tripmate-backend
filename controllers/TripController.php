<?php

class TripController
{
    private TripModel $tripModel;

    public function __construct(TripModel $tripModel)
    {
        $this->tripModel = $tripModel;
    }

    
    private function validateUploadedPdf(array $file): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return [false, 'Ошибка загрузки файла.'];
        }

        $tmpPath = (string)($file['tmp_name'] ?? '');
        if (!is_uploaded_file($tmpPath)) {
            return [false, 'Файл не прошёл проверку загрузки.'];
        }

        // 1. Проверка расширения
        $ext = strtolower(pathinfo((string)($file['name'] ?? ''), PATHINFO_EXTENSION));
        if ($ext !== 'pdf') {
            return [false, 'Разрешены только файлы с расширением .pdf.'];
        }

        // 2. Проверка реального MIME-типа по содержимому
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmpPath);
        if ($mime !== 'application/pdf') {
            return [false, 'Содержимое файла не соответствует формату PDF.'];
        }

        // 3. Проверка магических байтов заголовка (%PDF-)
        $fh = fopen($tmpPath, 'rb');
        if ($fh === false) {
            return [false, 'Не удалось прочитать содержимое файла.'];
        }
        $signature = fread($fh, 5);
        fclose($fh);

        if ($signature !== '%PDF-') {
            return [false, 'Файл повреждён или не является корректным PDF-документом.'];
        }

        // 4. Ограничение размера (например, до 5 МБ)
        if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
            return [false, 'Размер PDF-файла не должен превышать 5 МБ.'];
        }

        return [true, null];
    }

    
    public function create(array $post, array $files): array
    {
        $currentUserId = $_SESSION['user_id'] ?? null;
        $currentRole   = $_SESSION['role'] ?? 'guest';

        if ($currentUserId === null || !in_array($currentRole, ['organizer', 'admin'], true)) {
            http_response_code(403);
            return ['ok' => false, 'error' => 'Недостаточно прав для публикации поездки.'];
        }

        $routePdfPath = null;
        if (isset($files['route_pdf']) && ($files['route_pdf']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            [$valid, $err] = $this->validateUploadedPdf($files['route_pdf']);
            if (!$valid) {
                http_response_code(400);
                return ['ok' => false, 'error' => $err];
            }

            $uploadDir = dirname(__DIR__) . '/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $safeName = uniqid('route_', true) . '.pdf';
            if (!move_uploaded_file($files['route_pdf']['tmp_name'], $uploadDir . $safeName)) {
                http_response_code(500);
                return ['ok' => false, 'error' => 'Не удалось сохранить PDF-файл.'];
            }
            $routePdfPath = 'uploads/' . $safeName;
        }

        $tripId = $this->tripModel->create([
            'organizer_id' => (int)$currentUserId,
            'title'        => trim((string)($post['title'] ?? '')),
            'origin'       => trim((string)($post['origin'] ?? '')),
            'destination'  => trim((string)($post['destination'] ?? '')),
            'departure_at' => trim((string)($post['departure_at'] ?? '')),
            'capacity'     => max(1, (int)($post['capacity'] ?? 1)),
            'route_pdf'    => $routePdfPath,
        ]);

        http_response_code(201);
        return ['ok' => true, 'id' => $tripId];
    }

    public function handleRequest(): void
    {
        $message = null;
        $error   = null;
        $page    = $_GET['page'] ?? 'trips';
        $search  = trim((string)($_GET['q'] ?? ''));

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['create_trip'])) {
                $result = $this->create($_POST, $_FILES);
                if (!empty($result['ok'])) {
                    $message = 'Поездка создана (ID: ' . (int)$result['id'] . ')';
                    $page = 'trips';
                } else {
                    $error = $result['error'] ?? 'Ошибка создания поездки';
                    $page = 'create';
                }
            } elseif (isset($_POST['book_trip'])) {
                $tripId = (int)($_POST['trip_id'] ?? 0);
                $userId = (int)($_SESSION['user_id'] ?? 0);
                if ($userId <= 0) {
                    $error = 'Для бронирования необходимо войти в аккаунт.';
                } else {
                    $res = $this->tripModel->bookSeat($tripId, $userId);
                    if (!empty($res['ok'])) {
                        $message = 'Место успешно забронировано.';
                    } else {
                        $error = $res['error'] ?? 'Не удалось забронировать место.';
                    }
                }
            }
        }

        $trips = $this->tripModel->getAll();
        $bookings = [];
        $userPrefs = [
            'login' => $_SESSION['login'] ?? 'Гость',
            'theme' => $_SESSION['theme'] ?? 'light',
            'lang'  => $_SESSION['lang'] ?? 'ru',
        ];

        require dirname(__DIR__) . '/views/layout.php';
    }
}