<?php
require_once __DIR__ . '/../core/Database.php';

class TripModel {
    private mysqli $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAll(string $search = ''): array {
        if ($search !== '') {
            $like = '%' . $search . '%';
            $stmt = $this->db->prepare("
                SELECT t.*, u.login AS organizer_login
                FROM trips t
                JOIN users u ON t.organizer_id = u.id
                WHERE t.origin LIKE ? OR t.destination LIKE ? OR t.title LIKE ?
                ORDER BY t.travel_date ASC
            ");
            $stmt->bind_param("sss", $like, $like, $like);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }

        $res = $this->db->query("
            SELECT t.*, u.login AS organizer_login
            FROM trips t
            JOIN users u ON t.organizer_id = u.id
            ORDER BY t.travel_date ASC
        ");
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("
            SELECT t.*, u.login AS organizer_login
            FROM trips t
            JOIN users u ON t.organizer_id = u.id
            WHERE t.id = ?
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function create(array $data): int {
        $stmt = $this->db->prepare("
            INSERT INTO trips (organizer_id, title, origin, destination, travel_date, seats_total, seats_left, price_share, description, pdf_file)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $organizerId = (int)($data['organizer_id'] ?? 1);
        $seats = (int)$data['seats_total'];
        $price = (float)$data['price_share'];
        $pdf = $data['pdf_file'] ?? null;

        $stmt->bind_param(
            "issssiidss",
            $organizerId,
            $data['title'],
            $data['origin'],
            $data['destination'],
            $data['travel_date'],
            $seats,
            $seats,
            $price,
            $data['description'],
            $pdf
        );
        $stmt->execute();
        return $stmt->insert_id;
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare("
            UPDATE trips SET title = ?, origin = ?, destination = ?, travel_date = ?, price_share = ?, description = ?
            WHERE id = ?
        ");
        $price = (float)$data['price_share'];
        $stmt->bind_param(
            "ssssdsi",
            $data['title'],
            $data['origin'],
            $data['destination'],
            $data['travel_date'],
            $price,
            $data['description'],
            $id
        );
        return $stmt->execute();
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM trips WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function bookSeat(int $tripId, string $passengerName, int $seats = 1): bool {
        $this->db->begin_transaction();
        try {
            $stmt = $this->db->prepare("UPDATE trips SET seats_left = seats_left - ? WHERE id = ? AND seats_left >= ?");
            $stmt->bind_param("iii", $seats, $tripId, $seats);
            $stmt->execute();

            if ($stmt->affected_rows === 0) {
                $this->db->rollback();
                return false;
            }

            $ins = $this->db->prepare("INSERT INTO bookings (trip_id, passenger_name, seats_booked) VALUES (?, ?, ?)");
            $ins->bind_param("isi", $tripId, $passengerName, $seats);
            $ins->execute();

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollback();
            return false;
        }
    }

    public function getBookings(): array {
        $res = $this->db->query("
            SELECT b.id, b.passenger_name, b.seats_booked, b.created_at, t.title, t.origin, t.destination, t.travel_date
            FROM bookings b
            JOIN trips t ON b.trip_id = t.id
            ORDER BY b.created_at DESC
        ");
        return $res->fetch_all(MYSQLI_ASSOC);
    }
}