<?php

use App\Contract\NotifiableInterface;

require_once __DIR__ . '/../src/Contract/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/../src/Service/NotificationService.php';

$user = new Client(1, "Jean Dupont", "jean@email.com");

$ticket = new Ticket(
    12,
    "Connexion impossible",
    "Impossible de se connecter",
    "Haute",
    "ouvert",
    $user
);

$comment = new Comment(
    "Le problème est en cours de résolution.",
    $ticket->getId()
);

echo "Ticket notifiable : " . ($ticket instanceof NotifiableInterface ? "Oui" : "Non") . PHP_EOL;
echo "Comment notifiable : " . ($comment instanceof NotifiableInterface ? "Oui" : "Non") . PHP_EOL;

echo "Message ticket : " . $ticket->getNotificationMessage() . PHP_EOL;
echo "Message commentaire : " . $comment->getNotificationMessage() . PHP_EOL;

displayNotification($ticket);
displayNotification($comment);

$items = [
    $ticket,
    $comment
];

echo "--- Parcours de la collection ---" . PHP_EOL;
foreach ($items as $item) {
    displayNotification($item);
}

echo "Tous les tests sont terminés." . PHP_EOL;