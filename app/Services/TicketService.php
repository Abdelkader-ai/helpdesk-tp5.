<?php
declare(strict_types=1);

namespace App\Services;

use App\Entities\Ticket;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use InvalidArgumentException;
use RuntimeException;

final class TicketService
{
    private const PRIORITIES = ['low', 'normal', 'high', 'urgent'];
    private const STATUSES = ['open', 'in_progress', 'waiting', 'closed'];

    public function __construct(private TicketRepository $tickets, private UserRepository $users) {}

    public function createTicket(string $title, string $description, string $priority, int $userId): int
    {
        $title = trim($title);
        $description = trim($description);
        if ($title === '' || strlen($title) > 180) throw new InvalidArgumentException('Le titre est obligatoire (180 caractères maximum).');
        if (strlen($description) < 10) throw new InvalidArgumentException('La description doit contenir au moins 10 caractères.');
        if (!in_array($priority, self::PRIORITIES, true)) throw new InvalidArgumentException('Priorité invalide.');
        if ($this->users->findById($userId) === null) throw new RuntimeException('Utilisateur introuvable.');
        return $this->tickets->create(new Ticket(null, $title, $description, $priority, 'open', $userId));
    }

    public function getAllTickets(): array { return $this->tickets->findAll(); }
    public function getTicketsForUser(int $userId): array { return $this->tickets->findByUserId($userId); }

    public function getTicket(int $id): array
    {
        $ticket = $this->tickets->findById($id);
        if ($ticket === null) throw new RuntimeException('Ticket introuvable.');
        return $ticket;
    }

    public function updateTicket(int $id, string $title, string $description, string $priority, string $status): void
    {
        $existing = $this->getTicket($id);
        $title = trim($title);
        $description = trim($description);
        if ($title === '' || strlen($title) > 180) throw new InvalidArgumentException('Le titre est obligatoire (180 caractères maximum).');
        if (strlen($description) < 10) throw new InvalidArgumentException('La description doit contenir au moins 10 caractères.');
        if (!in_array($priority, self::PRIORITIES, true)) throw new InvalidArgumentException('Priorité invalide.');
        if (!in_array($status, self::STATUSES, true)) throw new InvalidArgumentException('Statut invalide.');
        $ticket = new Ticket($id, $title, $description, $priority, $status, (int) $existing['user_id']);
        $this->tickets->update($ticket);
    }

    public function deleteTicket(int $id): void
    {
        $this->getTicket($id);
        $this->tickets->delete($id);
    }
}
