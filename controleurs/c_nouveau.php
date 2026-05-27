<?php addLog('controleurs/c_nouveau.php');
?><?php

$texteNav = 'problème de création';
if ('joueur' === $num) { // création d'un nouveau joueur
    // importation des valeurs POST
    $options = array(
        'default' => null, // valeur à retourner si le filtre échoue
        // autres options ici...
        'min_range' => 1,
        'max_range' => 2
    );
    $nomNewItem = filter_input(INPUT_POST, 'nom', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $datenaiss = filter_input(INPUT_POST, 'datenaiss', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $genre = filter_input(INPUT_POST, 'radios', FILTER_VALIDATE_INT, $options);
    
    // Le pseudo saisi existe-t-il déjà ?
    if ($pdo->existeTIl($nomNewItem)) {
        $texteNav = 'Un joueur portant le nom de ' . $nomNewItem . ' existe déjà.';
    } else { // non, donc on peut le créer
        $pdo->addJoueur($nomNewItem, $datenaiss->format("Y-m-d"), $genre);
        $texteNav = 'Nouveau joueur ' . $nomNewItem . ' créé';
    }
} else if ('partie' === $num) { // création d'une nouvelle partie
    $args = array(
        'radios' => FILTER_VALIDATE_INT,
        'duree' => FILTER_VALIDATE_INT,
        'finjeu' => FILTER_SANITIZE_FULL_SPECIAL_CHARS,
        'idJ' => array('filter' => FILTER_VALIDATE_INT,
            'flags' => FILTER_REQUIRE_ARRAY), // TODO il faut vérifier les bornes
        'rang' => array('filter' => FILTER_VALIDATE_INT,
            'flags' => FILTER_REQUIRE_ARRAY) // TODO il faut vérifier les bornes
    );
    $myinputs = filter_input_array(INPUT_POST, $args);
    $lesJoueursSelectionnes = $myinputs['idJ'];
    $lesRangs = $myinputs['rang'];
    $pdo->addPartie($_SESSION['nc'], $lesJoueursSelectionnes, $lesRangs, $myinputs['duree'], $myinputs['finjeu'], $myinputs['radios']);
    $texteNav = 'Nouvelle partie créée';
}

include('controleurs/c_accueil.php');
