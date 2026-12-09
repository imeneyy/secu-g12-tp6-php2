
<?php
// Ouverture de la session (slides 125-126)
session_start();

// Retour a index.php si la session n'existe pas (slide 67)
if (!isset($_SESSION['persons'])) {
    header('Location: index.php');
    exit;
}

$persons = $_SESSION['persons'];

// Calcul du nombre de lignes (slide 65)
$lignes = count($persons);

// Calcul du total des points avec foreach (slide 69)
$points = 0;

foreach ($persons as $person) {
    $points = $points + $person['points'];
}

// Encodage JSON des trois variables (slides 131-132)
// Utilisation d'un tableau associatif (slide 64)
$json = json_encode(
    array(
        'persons' => $persons,
        'lignes' => $lignes,
        'points' => $points
    ),
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Console Tableau (JSON)</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div id="table_container">


    <div class="json-box">
        <pre><?php echo htmlspecialchars($json, ENT_QUOTES, 'UTF-8'); ?></pre>
    </div>

    <div class="controls">
        <a href="index.php" class="btn btn-blue">Retour</a>
    </div>

</div>

</body>
</html>
