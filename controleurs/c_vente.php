<?php addLog('controleurs/c_vente.php');

if (isset($_POST['id'])){
    $_SESSION['id'] = $_POST['id'];
}


$infoJeu = getJeu($_SESSION['id']);
//include_once $PATH . 'inc/class.Modele.php';

if (isset($_POST['valider'])) {
    
    if (isset($_POST['prix'])) {
        
        if (is_numeric($_POST['prix'])){
            $num = $pdo->getId($_SESSION['pseudo']);
            if (!$pdo->ventePresente($_SESSION['id'], $num['num'])){
                $prix = filter_input(INPUT_POST, 'prix', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                $etat = filter_input(INPUT_POST, 'etat', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
                
                $pdo->addJeu($_SESSION['id'], $infoJeu['name'], $infoJeu['image'], html_entity_decode($infoJeu['description']), $prix, $etat, $num);

                $vueChoisie = 'v_accueilInactif';
            }
            else {
                $messageErreur = 'Vente déjà mise en place';
                $vueChoisie = 'v_vente';
            }
        }
        else {
            $messageErreur = 'Le prix a mal été renseigné';
            $vueChoisie = 'v_vente';
            
            
        }
    }
    else {
        $messageErreur = 'Le prix doit être renseigné';
        $vueChoisie = 'v_vente';
    }
    
    
} else {
    $vueChoisie = 'v_vente';
    
}

//include('controleurs/c_accueil.php');