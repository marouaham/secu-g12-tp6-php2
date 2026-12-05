
<?php
// Démarrage de la session (slide 122).
session_start();

// Récupération du tableau associatif (slide 64).
$persons = $_SESSION['persons'];

// Calcul du nombre de lignes (fonction native, slide 130).
$lignes = count($persons);

// Initialisation du total.
$points = 0;

// Parcours du tableau avec foreach (slide 69).
foreach ($persons as $person) {
    $points += $person['points'];
}

// Conversion des données PHP au format JSON (slide 132).
header('Content-Type: application/json; charset=utf-8');

echo json_encode([
    "persons" => $persons,
    "lignes" => $lignes,
    "points" => $points
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
