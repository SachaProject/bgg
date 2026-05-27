<?php addLog('controleurs/c_ajouterJeu.php'); ?>

<?php



$etape = filter_input(INPUT_GET, 'e', FILTER_VALIDATE_INT);
$nomNewItem = filter_input(INPUT_POST, 'nom', FILTER_SANITIZE_STRING);

if (0 === $etape) {
    unset($_SESSION['nc']);
    $vueChoisie = 'v_ajouterJeu';
    $titre = "Ajouter un jeu à vendre";

} elseif (1 === $etape) {
    $typeJeu = filter_input(INPUT_POST, 'type_jeu', FILTER_SANITIZE_STRING);

    if (empty($nomNewItem)) {
        $jeuxTrouves = [];
        $debugErreur = "Veuillez entrer un nom de jeu.";
    } else {
        $jeuxTrouves = recherche($nomNewItem, $typeJeu);
        if (empty($jeuxTrouves)) {
            $debugErreur = "Aucun jeu trouvé pour « $nomNewItem » avec le type « $typeJeu ».";
        }
    }

    $vueChoisie = 'v_ajouterJeu';
    $titre = "Résultats de la recherche";

} else {
    $vueChoisie = 'v_erreur';
    $titre = "Erreur 404";
}
