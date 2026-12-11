<?php

require_once __DIR__ . '/../src/Contract/NotifiableInterface.php';
require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';

$client = new Client(1, "Lucas Martin", "lucas@email.com");

$ticket1 = new Ticket(
    327,
    "Ordinateur ne démarre plus",
    "Écran noir au démarrage",
    "basse",
    "ouvert",
    $client
);

$ticket2 = new Ticket(
    328,
    "Impossible d’accéder à la messagerie",
    "Erreur d'authentification webmail",
    "basse",
    "ouvert",
    $client
);

$ticket3 = new Ticket(
    329,
    "Problème d'imprimantes",
    "Impression bloquée en file d'attente",
    "basse",
    "ouvert",
    $client
);

$ticket3->changeTitle("Imprimante réglée");
$ticket3->changePriority("haute");
$ticket3->close();

$ticket1->display();
echo "---" . PHP_EOL;
$ticket2->display();
echo "---" . PHP_EOL;
$ticket3->display();