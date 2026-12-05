
<?php
// Syntaxe PHP : ouverture du script PHP (slide 58).

// Les sessions permettent de conserver les données entre les pages (slide 122).
session_start();

// Vérification de l'existence du tableau dans la session.
// Fonction native isset() (slide 130).
if (!isset($_SESSION['persons'])) {

    // Déclaration d'un tableau associatif (slide 64).
    $_SESSION['persons'] = [
        1 => ["nom" => "nom1", "prenom" => "prenom1", "points" => 5],
        2 => ["nom" => "nom2", "prenom" => "prenom2", "points" => 10],
        3 => ["nom" => "nom3", "prenom" => "prenom3", "points" => 15]
    ];
}

// Récupération du tableau de la session.
$persons = $_SESSION['persons'];

// Calcul du nombre de personnes.
// Fonction native count() (slide 130).
$lignes = count($persons);

// Initialisation du total des points.
$points = 0;

// Parcours du tableau avec la boucle foreach (slide 69).
foreach ($persons as $person) {
    $points += $person['points'];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des personnes</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
<div class="container">

    <table>
        <thead>
            <tr>
                <th class="col_number">N°</th>
                <th class="col_text">Nom</th>
                <th class="col_text">Prénom</th>
                <th class="col_number">Points</th>
                <th class="col_chkbox"></th>
            </tr>
        </thead>

        <tbody>
            <?php
            // Initialisation du numéro de ligne.
            $numero = 1;

            // Parcours du tableau associatif avec foreach (slide 69).
            foreach ($persons as $id => $person) {
            ?>
                <tr class="row">
                    <td class="col_number">
                        <?php echo $numero; ?>
                    </td>

                    <td class="col_text">
                        <?php echo htmlspecialchars($person['nom']); ?>
                    </td>

                    <td class="col_text">
                        <?php echo htmlspecialchars($person['prenom']); ?>
                    </td>

                    <td class="col_number">
                        <?php echo $person['points']; ?>
                    </td>

                    <td class="col_chkbox">
                        <input type="checkbox" name="id[]" value="<?php echo $id; ?>">
                    </td>
                </tr>
            <?php
                // Incrémentation du numéro.
                $numero++;
            }
            ?>
        </tbody>
    </table>

    <div class="summary">
        <p id="p1">
            <?php echo $lignes; ?> ligne(s)
        </p>

        <p id="p3">
            Total point(s): <?php echo $points; ?>
        </p>
    </div>

    <div class="buttons">
        <a href="dataJson.php" class="btn console">Console Tableau</a>
        <a href="formDelete.php" class="btn delete">Supprimer</a>
        <a href="formAdd.php" class="btn add">Ajouter</a>
    </div>

</div>
</body>
</html>
