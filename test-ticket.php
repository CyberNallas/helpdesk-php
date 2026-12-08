<?php

require_once __DIR__ . '/../src/Ticket.php';

$Ticket1 = new Ticket(
"327",
"Ordinateur ne démarre plus",
"loznoezhgzaffoizjfefdznlqbzeifnaz",
"low",
"open",
);

$Ticket2 = new Ticket(
"328",
"Impossible d’accéder à la messagerie",
"dkslzbnrfkdkslzfbsizhfbvnxqllqzpkfnfgl",
"low",
"open",
);



$Ticket3 = new Ticket(
    329,
    "Problème d'imprimantes",
    "flosfjvbnrfkdksefvodksnzpkfnfgl",
    "low",
    "open"
);

$Ticket3->changeTitle("Imprimante réglée");
$Ticket3->changePriority("high");
$Ticket3->status("close");

$Ticket3->display();
