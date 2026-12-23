<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Database\Database;
use PDO;

final class UserRepository
{
    private PDO $pdo;

    public function __construct() { $this->pdo = Database::getConnection(); }

    public function findByEmail(string $email): ?array
    {
        $statement = $this->pdo->prepare('SELECT id, firstname, lastname, email, password, role FROM users WHERE email = :email LIMIT 1');
        $statement->execute(['email' => $email]);
        $user = $statement->fetch();
        return $user ?: null;
    }

    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare('SELECT id, firstname, lastname, email, role FROM users WHERE id = :id');
        $statement->execute(['id' => $id]);
        $user = $statement->fetch();
        return $user ?: null;
    }
}
