<?php

class TripModel
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM trips WHERE id = ? LIMIT 1');
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $stmt->close();

        return $row ?: null;
    }

    public function getAll(string $search = ''): array
    {
        $sql = 'SELECT t.*, u.login AS organizer_login
                FROM trips t
                LEFT JOIN users u ON u.id = t.organizer_id';

        if ($search !== '') {
            $sql .= ' WHERE t.title LIKE ? OR t.origin LIKE ? OR t.destination LIKE ?';
        }

        $sql .= ' ORDER BY t.id DESC';

        if ($search === '') {
            $res = $this->db->query($sql);
            if (!$res) {
                return [];
            }
            return $res->fetch_all(MYSQLI_ASSOC);
        }

        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            return [];
        }

        $like = '%' . $search . '%';
        $stmt->bind_param('sss', $like, $like, $like);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();

        return $rows;
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO trips (organizer_id, title, origin, destination, departure_at, capacity, route_pdf)
                VALUES (?, ?, ?, ?, ?, ?, ?)';
        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException('Ошибка подготовки запроса INSERT: ' . $this->db->error);
        }

        $organizerId = (int)$data['organizer_id'];
        $title       = (string)$data['title'];
        $origin      = (string)$data['origin'];
        $destination = (string)$data['destination'];
        $departureAt = (string)$data['departure_at'];
        $capacity    = (int)$data['capacity'];
        $routePdf    = $data['route_pdf'];

        $stmt->bind_param(
            'issssis',
            $organizerId,
            $title,
            $origin,
            $destination,
            $departureAt,
            $capacity,
            $routePdf
        );
        $stmt->execute();
        $id = (int)$this->db->insert_id;
        $stmt->close();

        return $id;
    }

    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE trips
                SET title = ?, origin = ?, destination = ?, departure_at = ?, capacity = ?
                WHERE id = ?';
        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $title       = (string)$data['title'];
        $origin      = (string)$data['origin'];
        $destination = (string)$data['destination'];
        $departureAt = (string)$data['departure_at'];
        $capacity    = (int)$data['capacity'];

        $stmt->bind_param('ssssii', $title, $origin, $destination, $departureAt, $capacity, $id);
        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function bookSeat(int $tripId, int $userId): array
    {
        $this->db->begin_transaction();
        try {
            $stmt = $this->db->prepare(
                'SELECT capacity,
                        (SELECT COUNT(*) FROM bookings WHERE trip_id = ?) AS booked_count
                 FROM trips
                 WHERE id = ?
                 FOR UPDATE'
            );
            $stmt->bind_param('ii', $tripId, $tripId);
            $stmt->execute();
            $trip = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$trip) {
                $this->db->rollback();
                return ['ok' => false, 'code' => 404, 'error' => 'Поездка не найдена'];
            }

            if ((int)$trip['booked_count'] >= (int)$trip['capacity']) {
                $this->db->rollback();
                return ['ok' => false, 'code' => 409, 'error' => 'Свободных мест нет'];
            }

            $ins = $this->db->prepare('INSERT INTO bookings (trip_id, user_id) VALUES (?, ?)');
            $ins->bind_param('ii', $tripId, $userId);
            $ins->execute();
            $ins->close();

            $this->db->commit();
            return ['ok' => true, 'code' => 201];
        } catch (Throwable $e) {
            $this->db->rollback();
            return ['ok' => false, 'code' => 500, 'error' => 'Ошибка бронирования'];
        }
    }
}