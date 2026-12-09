
<?php
// Ouverture de la session pour retrouver les variables (slides 125-126)
session_start();

// Creation d'un tableau associatif de personnes si la session est vide (slide 64)
if (!array_key_exists('persons', $_SESSION)) {
    $_SESSION['persons'] = [
        ['nom' => 'nom1', 'prenom' => 'prenom1', 'points' => 5],
        ['nom' => 'nom2', 'prenom' => 'prenom2', 'points' => 10],
        ['nom' => 'nom3', 'prenom' => 'prenom3', 'points' => 15],
    ];
}

$persons = $_SESSION['persons'];

// Initialisation des variables (slide 60)
$sum = 0;
$i = 0;
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>TP6 - Gestion des personnes</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div id="table_container">
        <table>
            <tr>
                <th class="col_number">N°</th>
                <th class="col_text">Nom</th>
                <th class="col_text">Prénom</th>
                <th class="col_number">Points</th>
                <th class="col_chkbox">Select</th>
            </tr>

            <?php
// Boucle foreach pour remplir le tableau HTML (slide 69)
            foreach ($persons as $info) {
                $nom = $info['nom'] ?? '';
                $prenom = $info['prenom'] ?? '';
                $points = (int) ($info['points'] ?? 0);

                $sum += $points;
                $i++;

// Affichage des lignes du tableau HTML avec echo (slides 27, 61)
                echo "<tr class='row'>";

                echo "<td class='col_number'>" . $i . "</td>";
                echo "<td class='col_text'>" . htmlspecialchars($nom) . "</td>";
                echo "<td class='col_text'>" . htmlspecialchars($prenom) . "</td>";
                echo "<td class='col_number'>" . $points . "</td>";
                echo "<td class='col_chkbox'>";
                echo "<input type='checkbox' name='selection[]' value='" . $i . "' form='deleteForm'>";
                echo "</td>";

                echo "</tr>";
            }
            ?>
        </table>

        <div id="container_summary">
            <p id="p1"><?php echo $i; ?> ligne(s)</p>
            <p id="p2"></p>
            <p id="p3">Total point(s) = <?php echo $sum; ?></p>
        </div>

        <div id="container_btn">

            <form action="dataJson.php" method="POST">
                <input type="submit" value="Console Tableau" class="btn_consol">
            </form>
        
            <form id="deleteForm" action="formDelete.php" method="POST">
                <input type="submit" value="Supprimer" class="btn_del">
            </form>


            <form action="formAdd.php" method="POST">
                <input type="submit" value="Ajouter" class="btn_add">
            </form>

        </div>
    </div>
</body>
</html>
