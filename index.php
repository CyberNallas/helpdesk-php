
<?php

require_once 'Ticket.php';


$ticket1 = new Ticket(1, "Ordinateur ne démarre plus", "haute", "ouvert");

$ticket2 = new Ticket(2, "Problème de connexion Wi-Fi", "normale", "ouvert");

$ticket3 = new Ticket(3, "Accès à la messagerie impossible", "critique", "ouvert");


echo "<h1>Tickets avant modification</h1>";

$ticket1->display();
$ticket2->display();
$ticket3->display();


$ticket1->changePriority("critique");


$ticket2->changeTitle("Connexion Wi-Fi impossible");


$ticket3->changeStatus("ferme");


echo "<h1>Tickets après modification</h1>";

$ticket1->display();
$ticket2->display();
$ticket3->display();


echo "<h1>Tests des règles métier</h1>";


try {
    $ticket1->changePriority("urgente");
} catch (InvalidArgumentException $e) {
    echo "Erreur priorité : " . $e->getMessage() . "<br>";
}


try {
    $ticket2->changeTitle("   ");
} catch (InvalidArgumentException $e) {
    echo "Erreur titre : " . $e->getMessage() . "<br>";
}

?>
