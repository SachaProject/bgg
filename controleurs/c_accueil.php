<?php addLog('controleurs/c_accueil.php');
//1

if (!isset($_SESSION['super'])){
    $_SESSION['super'] = $pdo->getSuper($_SESSION['pseudo'])['super'];
}



if ($_SESSION['super'] === '1'){
    $listeVendeurs = $pdo->getVendeurs();
    $vueChoisie = 'v_listeVendeurs';
    $titre = "Liste vendeurs";
} else {
    $vueChoisie = 'v_accueilInactif';
    $titre = "Accueil";
}

