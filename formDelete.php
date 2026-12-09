
<?php
// Ouverture de la session (slides 125-126)
session_start();

// Recuperation du message d'erreur
$erreur = $_SESSION['error'] ?? "";
unset($_SESSION['error']);

// Recuperation des lignes selectionnees dans index.php
$selection = $_POST['selection'] ?? [];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div id="form_container" class="page_form">

    <?php
// Affichage de l'erreur (slide 67)
    if ($erreur !== "") {
        echo "<p class='error'>" . htmlspecialchars($erreur) . "</p>";
    }
    ?>

    <form action="deletePerson.php" method="POST">

        <?php
// Conservation des lignes selectionnees
        foreach ($selection as $numero) {
            if (ctype_digit((string)$numero)) {
                echo "<input type='hidden' name='selection[]' value='" . (int)$numero . "'>";
            }
        }
        ?>

        <div class="form_group">
            <label class="form_label" for="form_id">ID :</label>
            <input type="number" id="form_id" name="id" class="form_field"
                min="1" value="<?php echo count($selection) === 1 ? (int)$selection[0] : ''; ?>">
        </div>

        <div class="form_buttons">
            <button type="submit" class="btn btn-blue">Supprimer</button>
            <a href="index.php" class="btn btn-blue">Annuler</a>
        </div>

    </form>
</div>

</body>
</html>
