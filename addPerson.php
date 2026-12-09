
<?php
// Ouverture de la session pour modifier $persons
session_start();

// Acces seulement en POST et avec une session (slide 77, slide 66, slide 67)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['persons'])) {
    header('Location: index.php');
    exit;
}

// Fonction avec parametre et retour (slide 71)
// La superglobale POST est accessible dans la fonction (slides 76 et 91-93)
function lirePost($cle) {
    if (isset($_POST[$cle]) && is_string($_POST[$cle])) {
        return trim($_POST[$cle]);
    }
    return '';
}

// Recuperation des champs (slides 91-93)
$nom = lirePost('nom');
$prenom = lirePost('prenom');
$points = lirePost('points');

// Validation cote serveur : tableau indexe et conditions (slides 63 et 67)
$erreurs = array();

if ($nom === '') {
    $erreurs[] = "Le nom est obligatoire.";
}

if ($prenom === '') {
    $erreurs[] = "Le prenom est obligatoire.";
}

// ctype_digit : verification d'un entier positif (slides 129-130)
if ($points === '' || !ctype_digit($points) || strlen($points) > 9) {
    $erreurs[] = "Les points doivent etre un entier positif.";
}

// count (slide 65)
if (count($erreurs) > 0) {
    $_SESSION['error'] = implode(' ', $erreurs);
    header('Location: formAdd.php');
    exit;
}

// Ajout en fin de tableau (slide 63), casting en entier (slide 62)
$_SESSION['persons'][] = array(
    'nom' => $nom,
    'prenom' => $prenom,
    'points' => (int) $points
);

header('Location: index.php');
exit;
