<?php
declare(strict_types=1);

namespace App\Entities;

final class Ticket
{
    public function __construct(
        private ?int $id,
        private string $title,
        private string $description,
        private string $priority,
        private string $status,
        private int $userId,
        private ?string $createdAt = null,
        private ?string $updatedAt = null
    ) {}

    public function getId(): ?int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getDescription(): string { return $this->description; }
    public function getPriority(): string { return $this->priority; }
    public function getStatus(): string { return $this->status; }
    public function getUserId(): int { return $this->userId; }
    public function getCreatedAt(): ?string { return $this->createdAt; }
    public function getUpdatedAt(): ?string { return $this->updatedAt; }
}
