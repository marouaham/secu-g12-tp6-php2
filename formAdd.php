
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
</head>
<body>

    <h2>Ajouter une personne</h2>

    <!-- Structure d'un formulaire HTML : slides 90-92 -->
    <form action="addPerson.php" method="POST">

        <!-- Champ de saisie : slide 82 -->
        <label>Nom :</label>
        <input type="text" name="nom" required>

        <br><br>

        <!-- Champ de saisie : slide 82 -->
        <label>Prénom :</label>
        <input type="text" name="prenom" required>

        <br><br>

        <!-- Champ numérique : slide 82 -->
        <label>Points :</label>
        <input type="number" name="points" required>

        <br><br>

        <!-- Bouton de soumission : slide 93 -->
        <button type="submit">Ajouter</button>

    </form>

    <a href="index.php">Retour</a>

</body>
</html>
