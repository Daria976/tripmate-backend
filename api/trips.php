<?php
// api/trips.php

header('Content-Type: application/json; charset=UTF-8');

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../models/TripModel.php';

Database::startDbSession();

$db        = Database::getConnection();
$tripModel = new TripModel($db);
$method    = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id > 0) {
        $trip = $tripModel->findById($id);
        if (!$trip) {
            http_response_code(404);
            echo json_encode(['error' => 'Поездка не найдена'], JSON_UNESCAPED_UNICODE);
            exit;
        }
        echo json_encode(['trip' => $trip], JSON_UNESCAPED_UNICODE);
        exit;
    }

    echo json_encode(['trips' => $tripModel->getAll()], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($method === 'PUT') {
    $currentUserId = $_SESSION['user_id'] ?? null;
    $currentRole   = $_SESSION['role'] ?? 'guest';

    if ($currentUserId === null) {
        http_response_code(401);
        echo json_encode(['error' => 'Требуется авторизация'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $tripId = (int)($_GET['id'] ?? 0);
    $trip   = $tripModel->findById($tripId);

    if (!$trip) {
        http_response_code(404);
        echo json_encode(['error' => 'Поездка не найдена'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ((int)$trip['organizer_id'] !== (int)$currentUserId && $currentRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Доступ запрещён: редактировать поездку может только её организатор'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $input = json_decode((string)file_get_contents('php://input'), true);
    if (!is_array($input)) {
        http_response_code(400);
        echo json_encode(['error' => 'Некорректный JSON'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $capacity = (int)($input['capacity'] ?? $trip['capacity'] ?? 0);
    if ($capacity < 1) {
        http_response_code(422);
        echo json_encode(['error' => 'Поле capacity должно быть не меньше 1'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $ok = $tripModel->update($tripId, [
        'title'        => trim((string)($input['title'] ?? $trip['title'])),
        'origin'       => trim((string)($input['origin'] ?? $trip['origin'])),
        'destination'  => trim((string)($input['destination'] ?? $trip['destination'])),
        'departure_at' => trim((string)($input['departure_at'] ?? $trip['departure_at'])),
        'capacity'     => $capacity,
    ]);

    if (!$ok) {
        http_response_code(500);
        echo json_encode(['error' => 'Не удалось обновить поездку'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $updated = $tripModel->findById($tripId);

    http_response_code(200);
    echo json_encode([
        'status' => 'ok',
        'trip'   => $updated,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Метод не поддерживается'], JSON_UNESCAPED_UNICODE);