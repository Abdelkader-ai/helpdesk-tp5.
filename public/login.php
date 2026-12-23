<?php
require dirname(__DIR__) . '/config/bootstrap.php';

use App\Repositories\UserRepository;
use App\Services\AuthService;

if (!empty($_SESSION['user'])) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $service = new AuthService(new UserRepository());
    $user = $service->authenticate((string) ($_POST['email'] ?? ''), (string) ($_POST['password'] ?? ''));
    if ($user !== null) {
        session_regenerate_id(true);
        $_SESSION['user'] = $user;
        header('Location: index.php');
        exit;
    }
    $error = 'E-mail ou mot de passe incorrect.';
}
?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Connexion Helpdesk</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="bg-light"><main class="container py-5" style="max-width:480px"><div class="card"><div class="card-body p-4"><h1 class="h3 mb-3">Connexion Helpdesk</h1><?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><div class="mb-3"><label class="form-label">E-mail</label><input class="form-control" type="email" name="email" required></div><div class="mb-3"><label class="form-label">Mot de passe</label><input class="form-control" type="password" name="password" required></div><button class="btn btn-primary w-100">Se connecter</button></form></div></div></main></body></html>
