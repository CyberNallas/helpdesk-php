<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\TicketController;
use App\Entities\User;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);
$controller = new TicketController($service);

$demandeur = new User(1, 'Alice', 'alice@example.com');

$ticket1 = $controller->create('Écran noir au démarrage', 'Le poste affiche un écran noir après mise sous tension.', $demandeur, 'haute');
$ticket2 = $controller->create('Problème de messagerie', 'Impossible de recevoir ou envoyer des e-mails.', $demandeur, 'moyenne');

echo "Liste des tickets :\n";
foreach ($controller->index() as $ticket) {
    echo "- #" . $ticket->getId() . " : " . $ticket->getTitle() . " [" . $ticket->getStatus() . "]\n";
}

$detailTicket1 = $controller->show($ticket1->getId());
echo "\nDétail du premier ticket (#" . $detailTicket1->getId() . ") : " . $detailTicket1->getTitle() . " - " . $detailTicket1->getDescription() . " [" . $detailTicket1->getStatus() . "]\n";

$controller->close($ticket1->getId());
echo "\nPremier ticket fermé.\n";

echo "\nListe des tickets après fermeture :\n";
foreach ($controller->index() as $ticket) {
    echo "- #" . $ticket->getId() . " : " . $ticket->getTitle() . " [" . $ticket->getStatus() . "]\n";
}

$verifTicket1 = $controller->show($ticket1->getId());
echo "\nVérification statut ticket #1 : " . $verifTicket1->getStatus() . "\n";

try {
    $controller->close($ticket1->getId());
    echo "ERREUR : la seconde fermeture aurait dû être refusée.\n";
} catch (RuntimeException $e) {
    echo "Seconde fermeture refusée comme prévu : " . $e->getMessage() . "\n";
}