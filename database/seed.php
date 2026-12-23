<?php
require dirname(__DIR__) . '/config/bootstrap.php';

use App\Database\Database;

$pdo = Database::getConnection();
$users = [
    ['Camille', 'Martin', 'camille@example.test', 'User123!'],
    ['Alex', 'Durand', 'alex@example.test', 'Tech123!'],
];
foreach ($users as [$firstname, $lastname, $email, $password]) {
    $check = $pdo->prepare('SELECT id FROM users WHERE email = :email');
    $check->execute(['email' => $email]);
    if (!$check->fetch()) {
        $insert = $pdo->prepare('INSERT INTO users (firstname, lastname, email, password, role) VALUES (:firstname, :lastname, :email, :password, :role)');
        $insert->execute(['firstname' => $firstname, 'lastname' => $lastname, 'email' => $email, 'password' => password_hash($password, PASSWORD_DEFAULT), 'role' => $email === 'alex@example.test' ? 'technician' : 'user']);
    }
}
echo "Utilisateurs de démonstration créés ou déjà présents.\n";
