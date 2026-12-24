<?php


class TripModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM trips WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO trips (organizer_id, title, origin, destination, departure_at, capacity, route_pdf)
                VALUES (:organizer_id, :title, :origin, :destination, :departure_at, :capacity, :route_pdf)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':organizer_id' => $data['organizer_id'],
            ':title'        => $data['title'],
            ':origin'       => $data['origin'],
            ':destination'  => $data['destination'],
            ':departure_at' => $data['departure_at'],
            ':capacity'     => $data['capacity'],
            ':route_pdf'    => $data['route_pdf'],
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE trips
                SET title        = :title,
                    origin       = :origin,
                    destination  = :destination,
                    departure_at = :departure_at,
                    capacity     = :capacity
                WHERE id = :id';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':id'           => $id,
            ':title'        => $data['title'],
            ':origin'       => $data['origin'],
            ':destination'  => $data['destination'],
            ':departure_at' => $data['departure_at'],
            ':capacity'     => (int)$data['capacity'],
        ]);
    }

    
    public function bookSeat(int $tripId, int $userId): array
    {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare(
                'SELECT capacity,
                        (SELECT COUNT(*) FROM bookings WHERE trip_id = :tid) AS booked_count
                 FROM trips
                 WHERE id = :id
                 FOR UPDATE'
            );
            $stmt->execute([':tid' => $tripId, ':id' => $tripId]);
            $trip = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$trip) {
                $this->pdo->rollBack();
                return ['ok' => false, 'code' => 404, 'error' => 'Поездка не найдена'];
            }

            if ((int)$trip['booked_count'] >= (int)$trip['capacity']) {
                $this->pdo->rollBack();
                return ['ok' => false, 'code' => 409, 'error' => 'Свободных мест нет'];
            }

            $ins = $this->pdo->prepare('INSERT INTO bookings (trip_id, user_id) VALUES (:tid, :uid)');
            $ins->execute([':tid' => $tripId, ':uid' => $userId]);

            $this->pdo->commit();
            return ['ok' => true, 'code' => 201];
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            return ['ok' => false, 'code' => 500, 'error' => 'Ошибка бронирования'];
        }
    }
}