<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Database\Database;
use App\Entities\Ticket;
use PDO;

final class TicketRepository
{
    private PDO $pdo;

    public function __construct() { $this->pdo = Database::getConnection(); }

    public function findAll(): array
    {
        return $this->pdo->query('SELECT t.*, u.firstname, u.lastname FROM tickets t JOIN users u ON u.id = t.user_id ORDER BY t.created_at DESC')->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare('SELECT t.*, u.firstname, u.lastname FROM tickets t JOIN users u ON u.id = t.user_id WHERE t.id = :id');
        $statement->execute(['id' => $id]);
        $ticket = $statement->fetch();
        return $ticket ?: null;
    }

    public function findByUserId(int $userId): array
    {
        $statement = $this->pdo->prepare('SELECT t.*, u.firstname, u.lastname FROM tickets t JOIN users u ON u.id = t.user_id WHERE t.user_id = :user_id ORDER BY t.created_at DESC');
        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll();
    }

    public function create(Ticket $ticket): int
    {
        $statement = $this->pdo->prepare('INSERT INTO tickets (title, description, priority, status, user_id) VALUES (:title, :description, :priority, :status, :user_id)');
        $statement->execute([
            'title' => $ticket->getTitle(),
            'description' => $ticket->getDescription(),
            'priority' => $ticket->getPriority(),
            'status' => $ticket->getStatus(),
            'user_id' => $ticket->getUserId(),
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(Ticket $ticket): bool
    {
        $statement = $this->pdo->prepare('UPDATE tickets SET title = :title, description = :description, priority = :priority, status = :status WHERE id = :id');
        $statement->execute([
            'title' => $ticket->getTitle(),
            'description' => $ticket->getDescription(),
            'priority' => $ticket->getPriority(),
            'status' => $ticket->getStatus(),
            'id' => $ticket->getId(),
        ]);
        return $statement->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $statement = $this->pdo->prepare('DELETE FROM tickets WHERE id = :id');
        $statement->execute(['id' => $id]);
        return $statement->rowCount() > 0;
    }
}
