
<?php
// Ouverture de la session (slides 125-126)
session_start();

// Acces seulement en POST et avec une session (slides 77, 66 et 67)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['persons'])) {
    header('Location: index.php');
    exit;
}

// Fonction avec parametre et retour (slide 71)
function lirePost($cle) {
    if (isset($_POST[$cle]) && is_string($_POST[$cle])) {
        return trim($_POST[$cle]);
    }
    return '';
}

// Nombre de lignes (slide 65)
$lignes = count($_SESSION['persons']);

// Recuperation des cases cochees
$selection = $_POST['selection'] ?? [];

// Si aucune case n'est cochee, on utilise l'ID saisi
if (count($selection) === 0) {

// Recuperation de l'ID (slides 91-93)
    $id = lirePost('id');

// Verification de l'ID (slide 67)
    if ($id === '' || !ctype_digit($id)) {
        $_SESSION['error'] = "L'ID doit être un entier positif.";
        header('Location: formDelete.php');
        exit;
    }

// Casting en entier (slide 62)
    $id = (int) $id;

    // Verification que l'ID existe
    if ($id < 1 || $id > $lignes) {
        $_SESSION['error'] = "Aucune ligne ne porte cet ID.";
        header('Location: formDelete.php');
        exit;
        }

// Suppression de la ligne (slide 63)
    unset($_SESSION['persons'][$id - 1]);

// Reindexation du tableau (slide 65)
    $_SESSION['persons'] = array_values($_SESSION['persons']);

} else {

// Creation d'un tableau contenant les numeros valides
    $ids = array();

    foreach ($selection as $numero) {
        if (ctype_digit((string) $numero)) {
            $numero = (int) $numero;

            if ($numero >= 1 && $numero <= $lignes) {
                $ids[] = $numero;
            }
        }
    }

// Tri decroissant pour conserver les indices (slide 65)
    rsort($ids);

// Suppression des lignes selectionnees
    foreach ($ids as $id) {
        unset($_SESSION['persons'][$id - 1]);
    }

// Reindexation du tableau (slide 65)
    $_SESSION['persons'] = array_values($_SESSION['persons']);
}

header('Location: index.php');
exit;
