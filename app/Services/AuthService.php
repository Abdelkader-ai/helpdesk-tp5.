<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\UserRepository;

final class AuthService
{
    public function __construct(private UserRepository $users) {}

    public function authenticate(string $email, string $password): ?array
    {
        $user = $this->users->findByEmail(trim($email));
        if ($user === null || !password_verify($password, $user['password'])) return null;
        unset($user['password']);
        return $user;
    }
}
