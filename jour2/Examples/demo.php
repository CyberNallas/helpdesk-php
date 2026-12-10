```php
<?php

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

displayNotification($ticket);
displayNotification($comment);

$notifications = [$ticket, $comment];

foreach ($notifications as $notification) {
    displayNotification($notification);
}
