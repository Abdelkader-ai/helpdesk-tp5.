<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Services\TicketService;

final class TicketController
{
    public function __construct(private TicketService $service) {}
    public function index(int $userId, string $role): array
    {
        return $role === 'user' ? $this->service->getTicketsForUser($userId) : $this->service->getAllTickets();
    }
    public function show(int $id): array { return $this->service->getTicket($id); }
    public function create(string $title, string $description, string $priority, int $userId): int
    {
        return $this->service->createTicket($title, $description, $priority, $userId);
    }
    public function update(int $id, string $title, string $description, string $priority, string $status): void
    {
        $this->service->updateTicket($id, $title, $description, $priority, $status);
    }
    public function delete(int $id): void { $this->service->deleteTicket($id); }
}
