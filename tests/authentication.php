<?php
require dirname(__DIR__) . '/config/bootstrap.php';

use App\Repositories\UserRepository;
use App\Services\AuthService;

$auth = new AuthService(new UserRepository());
if ($auth->authenticate('camille@example.test', 'User123!') === null) throw new RuntimeException('Échec connexion valide.');
if ($auth->authenticate('camille@example.test', 'incorrect') !== null) throw new RuntimeException('Le mauvais mot de passe a été accepté.');
if ($auth->authenticate('absent@example.test', 'User123!') !== null) throw new RuntimeException('Un compte inconnu a été accepté.');
echo "Tests authentification réussis.\n";
