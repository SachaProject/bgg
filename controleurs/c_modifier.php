<?php addLog('controleurs/c_modifier.php');

if (Session::isLogged()) {// correctement conecté ?
    if ('supprimer' === $uc) { // on supprime une partie
        $pdo->deletePartie($num);
    } elseif ('modifier' === $uc) {// on modifie un joueur
        // importation des valeurs POST
    $options = array(
        'default' => null, // valeur à retourner si le filtre échoue
        // autres options ici...
        'min_range' => 1,
        'max_range' => 2
    );
    $nomNewItem = filter_input(INPUT_POST, 'nom', FILTER_SANITIZE_STRING);
    $id = filter_input(INPUT_POST, 'idjoueur', FILTER_VALIDATE_INT);
    $datenaiss = filter_input(INPUT_POST, 'datenaiss', FILTER_SANITIZE_STRING);
    $genre = filter_input(INPUT_POST, 'radios', FILTER_VALIDATE_INT, $options);
    $pdo->modifyJoueur($id,$nomNewItem, $datenaiss, $genre);
    $texteNav = 'Joueur ' . $nomNewItem . ' modifié';
    }
}
include('controleurs/c_accueil.php');

