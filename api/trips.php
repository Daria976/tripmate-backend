<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . '/../models/TripModel.php';

$model = new TripModel();
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            $trip = $model->getById((int)$_GET['id']);
            if ($trip) {
                echo json_encode($trip, JSON_UNESCAPED_UNICODE);
            } else {
                http_response_code(404);
                echo json_encode(["message" => "Trip not found"], JSON_UNESCAPED_UNICODE);
            }
        } else {
            echo json_encode($model->getAll($_GET['q'] ?? ''), JSON_UNESCAPED_UNICODE);
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        if (isset($data['title'], $data['origin'], $data['destination'], $data['travel_date'], $data['seats_total'], $data['price_share'])) {
            $id = $model->create($data);
            http_response_code(201);
            echo json_encode(["message" => "Trip created", "id" => $id], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Invalid trip data"], JSON_UNESCAPED_UNICODE);
        }
        break;

    case 'PUT':
        parse_str($_SERVER['QUERY_STRING'] ?? '', $params);
        $id = (int)($params['id'] ?? 0);
        $data = json_decode(file_get_contents("php://input"), true);
        if ($id > 0 && isset($data['title'], $data['origin'], $data['destination'], $data['travel_date'], $data['price_share'])) {
            $model->update($id, $data);
            echo json_encode(["message" => "Trip updated"], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Invalid ID or data"], JSON_UNESCAPED_UNICODE);
        }
        break;

    case 'DELETE':
        parse_str($_SERVER['QUERY_STRING'] ?? '', $params);
        $id = (int)($params['id'] ?? 0);
        if ($id > 0) {
            $model->delete($id);
            echo json_encode(["message" => "Trip deleted"], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Missing ID"], JSON_UNESCAPED_UNICODE);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["message" => "Method not allowed"], JSON_UNESCAPED_UNICODE);
}