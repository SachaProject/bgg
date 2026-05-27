<?php addLog('controleurs/c_modifier_session.php');
?><?php

// importation des valeurs POST
$options = array(
    'default' => null, // valeur à retourner si le filtre échoue
    // autres options ici...
    'min_range' => 0,
    'max_range' => $pdo->getMaxNumClasseur()
);
$nc = filter_input(INPUT_GET, 'nc', FILTER_VALIDATE_INT, $options);
$etape = filter_input(INPUT_GET, 'e', FILTER_VALIDATE_INT);
$nomNewItem = filter_input(INPUT_POST, 'nom', FILTER_SANITIZE_STRING);

// début du traitement
if (0 === $etape) {// gestion de l'affichage du formulaire    
    //unset($_SESSION['nc']);
    $vueChoisie = 'v_modifier_session';
    $titre = "Modifier une session";
    $maSession = $pdo->getUnClasseur($nc);
    
} elseif (1 === $etape) {// création du classeur
    $debutd = filter_input(INPUT_POST, 'debutle', FILTER_SANITIZE_STRING);
    $find = filter_input(INPUT_POST, 'finle', FILTER_SANITIZE_STRING);
    $debuth = filter_input(INPUT_POST, 'debuta', FILTER_SANITIZE_STRING);
    $finh = filter_input(INPUT_POST, 'fina', FILTER_SANITIZE_STRING);
    $debut = DateTime::createFromFormat("d/m/Y H:i", $debutd . ' ' . $debuth);
    $fin = DateTime::createFromFormat("d/m/Y H:i", $find . ' ' . $finh);
    $maSession = $pdo->getUnClasseur($nc);
    //$_SESSION['nc'] = $pdo->setClasseur($nomNewItem, $debut->format('Y-m-d H:i:s'), $fin->format('Y-m-d H:i:s'));
    //$_SESSION['nomsession'] = $nomNewItem;
    //$texteNav = 'Nouvelle session créée : ' . $_SESSION['nc'] . ' ' . $nomNewItem;
    $formatDebut = $debut->format('Y-m-d H:i:s');
    $formatFin = $fin->format('Y-m-d H:i:s');
    if ($formatFin !== $maSession['fin']){
        $pdo->setFin($nc, $formatFin);
    }
    if ($nomNewItem !== $maSession['libelle']){
        $pdo->setNomClasseur($nc, $nomNewItem);
    }
    $pdo->setDebut($nc, $formatDebut);
    $nc = $_SESSION['nc'];
    $uc = "accueil";
    $num = 'choixsession';
    include('controleurs/c_accueil.php');
} else {
    $vueChoisie = 'v_erreur';
    $titre = "Erreur 404";
}