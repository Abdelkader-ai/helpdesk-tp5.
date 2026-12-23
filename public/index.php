<?php
require dirname(__DIR__) . '/config/bootstrap.php';
require_auth();

use App\Controllers\TicketController;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Services\TicketService;

$user = $_SESSION['user'];
$controller = new TicketController(new TicketService(new TicketRepository(), new UserRepository()));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        $action = $_POST['action'] ?? '';
        if ($action === 'create') {
            $controller->create((string) ($_POST['title'] ?? ''), (string) ($_POST['description'] ?? ''), (string) ($_POST['priority'] ?? 'normal'), (int) $user['id']);
            flash('Ticket créé.');
        } elseif ($action === 'update' && $user['role'] !== 'user') {
            $controller->update((int) ($_POST['id'] ?? 0), (string) ($_POST['title'] ?? ''), (string) ($_POST['description'] ?? ''), (string) ($_POST['priority'] ?? ''), (string) ($_POST['status'] ?? ''));
            flash('Ticket modifié.');
        } elseif ($action === 'delete' && $user['role'] !== 'user') {
            $controller->delete((int) ($_POST['id'] ?? 0));
            flash('Ticket supprimé.');
        } else {
            http_response_code(403);
            exit('Action non autorisée.');
        }
    } catch (Throwable $exception) {
        flash($exception->getMessage());
    }
    header('Location: index.php');
    exit;
}

$tickets = $controller->index((int) $user['id'], (string) $user['role']);
?>
<!doctype html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Helpdesk - Tickets</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><nav class="navbar navbar-dark bg-dark"><div class="container"><span class="navbar-brand">Helpdesk</span><div class="text-white"><?= e($user['firstname'] . ' ' . $user['lastname']) ?> · <?= e($user['role']) ?> · <form method="post" action="logout.php" class="d-inline"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><button class="btn btn-link text-white p-0">Déconnexion</button></form></div></div></nav>
<main class="container py-4"><?php show_flash(); ?><div class="row g-4"><section class="col-lg-4"><div class="card"><div class="card-body"><h1 class="h4">Créer un ticket</h1><form method="post"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="create"><div class="mb-3"><label class="form-label">Titre</label><input class="form-control" name="title" maxlength="180" required></div><div class="mb-3"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="4" minlength="10" required></textarea></div><div class="mb-3"><label class="form-label">Priorité</label><select class="form-select" name="priority"><option value="low">Basse</option><option value="normal" selected>Normale</option><option value="high">Haute</option><option value="urgent">Urgente</option></select></div><button class="btn btn-primary">Créer</button></form></div></div></section>
<section class="col-lg-8"><h2 class="h4">Tickets</h2><?php if (!$tickets): ?><p>Aucun ticket.</p><?php endif; ?><?php foreach ($tickets as $ticket): ?><div class="card mb-3"><div class="card-body"><div class="d-flex justify-content-between"><h3 class="h5"><a class="link-dark" href="ticket.php?id=<?= e($ticket['id']) ?>">#<?= e($ticket['id']) ?> — <?= e($ticket['title']) ?></a></h3><span class="badge text-bg-secondary"><?= e($ticket['status']) ?></span></div><p><?= nl2br(e($ticket['description'])) ?></p><p class="small text-muted mb-2">Priorité : <?= e($ticket['priority']) ?> · Auteur : <?= e($ticket