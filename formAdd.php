
<?php
// Ouverture de la session (slides 125-126)
session_start();

// Recuperation du message d'erreur venant de addPerson.php
$erreur = "";

if (isset($_SESSION['error'])) {
    $erreur = $_SESSION['error'];
    unset($_SESSION['error']);
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div id="form_container" class="page_form">

    <?php
// Affichage de l'erreur s'il y en a une (slide 67)
    if ($erreur !== "") {
        echo "<p class=\"error\">" . htmlspecialchars($erreur) . "</p>";
    }
    ?>
 
    <form action="addPerson.php" method="POST">

        <div class="form_group">
            <label class="form_label" for="form_nom">Nom:</label>
            <input type="text" id="form_nom" name="nom" class="form_field">
        </div>

        <div class="form_group">
            <label class="form_label" for="form_prenom">Prenom:</label>
            <input type="text" id="form_prenom" name="prenom" class="form_field">
        </div>

        <div class="form_group">
            <label class="form_label" for="form_points">Points:</label>
            <input type="number" id="form_points" name="points" class="form_field">
        </div>

        <div class="form_buttons">
            <button type="submit" class="btn btn-blue">Ajouter</button>
            <a href="index.php" class="btn btn-blue">Annuler</a>
        </div>

    </form>
</div>

</body>
</html>
