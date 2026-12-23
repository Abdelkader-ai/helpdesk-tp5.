<?php
require dirname(__DIR__) . '/config/bootstrap.php';
require_auth();

use App\Controllers\TicketController;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Services\TicketService;

$user = $_SESSION['user'];
$controller = new TicketController(new TicketService(new TicketRepository(), new UserRepository()));
try {
    $ticket = $controller->show((int) ($_GET['id'] ?? 0));
    if ($user['role'] === 'user' && (int) $ticket['user_id'] !== (int) $user['id']) {
        http_response_code(403);
        exit('Accès interdit.');
    }
} catch (RuntimeException $exception) {
    http_response_code(404);
    exit('Ticket introuvable.');
}
?>
<!doctype html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Détail du ticket #<?= e($ticket['id']) ?> - Helpdesk</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><nav class="navbar navbar-dark bg-dark"><div class="container"><a class="navbar-brand" href="index.php">Helpdesk</a><form method="post" action="logout.php"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><button class="btn btn-link text-white">Déconnexion</button></form></div></nav>
<main class="container py-4"><a class="btn btn-outline-secondary btn-sm mb-3" href="index.php">Retour aux tickets</a><div class="card"><div class="card-body"><h1 class="h3">Ticket #<?= e($ticket['id']) ?> — <?= e($ticket['title']) ?></h1><p><?= nl2br(e($ticket['description'])) ?></p><dl class="row"><dt class="col-sm-3">Statut</dt><dd class="col-sm-9"><?= e($ticket['status']) ?></dd><dt class="col-sm-3">Priorité</dt><dd class="col-sm-9"><?= e($ticket['priority']) ?></dd><dt class="col-sm-3">Demandeur</dt><dd class="col-sm-9"><?= e($ticket['firstname'] . ' ' . $ticket['lastname']) ?></dd><dt class="col-sm-3">Créé le</dt><dd class="col-sm-9"><?= e($ticket['created_at']) ?></dd></dl></div></div></main></body></html>
