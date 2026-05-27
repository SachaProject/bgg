<?php


$PATH = '';
require_once $PATH . 'inc/fonctions.php'; //appelle tous les 'include' et fonctions utilitaires
if (isset($_SESSION['log'])){
    addLog('index.php');

}

/*
 * examinons les paramètres get 
 */

if (!filter_has_var(INPUT_GET, 'uc')) {//s'il n'y a pas d'uc alors on initie le comportement par défaut
    $uc = 'defaut';
    $num = 'actuelle';
} else { // s'il y a un uc, on l'utilise après l'avoir nettoyé
    $uc = filter_input(INPUT_GET, 'uc', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    if (filter_has_var(INPUT_GET,'num')) {
        $num = filter_input(INPUT_GET, 'num', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    } else {// pas de num -> valeur par défaut
        $num = "actuelle";
    }
}
if ($uc === 'login') {
    addLog('avant include c_login');
    include('controleurs/c_login.php');
    addLog('après include c_login');
}
// si l'utilisateur n'est pas identifié, il doit le faire
if (!Session::isLogged()) {
    $texteNav = "Vous n'êtes pas connecté.";
    $vueChoisie = 'v_login';
    $titre = "Connectez-vous";
} else {// à partir d'ici, l'utilisateur est forcément connecté
    // justement on enregistre la dernière activité de l'utilisateur dans la BD
    $pdo->setDerniereCx($_SESSION['numUtil']);
    
    $nc = filter_input(INPUT_GET, 'nc', FILTER_SANITIZE_STRING);
    //aiguillage principal
    include('controleurs/c_accueil.php');
    //echo $uc;
    switch ($uc) {
        case 'ajouterJeu': {// uc création session
                include("controleurs/c_ajouterJeu.php");
                break;
            }
        case 'mettre_vente' : {// uc modifier la session
                include("controleurs/c_vente.php");
                break;
        }
        case 'voirJeu' : {// uc modifier la session
                include("controleurs/c_visualiserJeux.php");
                break;
        }
        
        case 'defaut' :;
        default :  // par défaut 
    }
}
include('vues/v_principal.php');
addLog('fin index.php');