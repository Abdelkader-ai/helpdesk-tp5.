<?php
require dirname(__DIR__) . '/config/bootstrap.php';

use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Services\TicketService;

$users = new UserRepository();
$user = $users->findByEmail('camille@example.test');
if (!$user) exit("Lancez d'abord php database/seed.php\n");
$service = new TicketService(new TicketRepository(), $users);
$id = $service->createTicket('Test CRUD Helpdesk', 'Description de test suffisamment longue.', 'normal', (int) $user['id']);
$ticket = $service->getTicket($id);
if ((int) $ticket['id'] !== $id) throw new RuntimeException('Échec création/lecture.');
$service->updateTicket($id, 'Ticket modifié', 'Description modifiée suffisamment longue.', 'high', 'in_progress');
if ($service->getTicket($id)['priority'] !== 'high') throw new RuntimeException('Échec modification.');
$service->deleteTicket($id);
try { $service->getTicket($id); throw new RuntimeException('Le ticket aurait dû être absent.'); }
catch (RuntimeException $exception) { if ($exception->getMessage() !== 'Ticket introuvable.') throw $exception; }
echo "Test CRUD réussi.\n";
