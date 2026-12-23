<?php
declare(strict_types=1);

namespace App\Entities;

final class User
{
    public function __construct(
        private ?int $id,
        private string $firstname,
        private string $lastname,
        private string $email,
        private string $password,
        private string $role = 'user'
    ) {}

    public function getId(): ?int { return $this->id; }
    public function getFirstname(): string { return $this->firstname; }
    public function getLastname(): string { return $this->lastname; }
    public function getEmail(): string { return $this->email; }
    public function getPassword(): string { return $this->password; }
    public function getRole(): string { return $this->role; }
}
