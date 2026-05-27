<?php addLog('controleurs/c_visualiserJeux.php');
?><?php
if ($_SESSION['super'] === '1'){
    if (isset($_POST['id'])){
        $_SESSION['idV'] = $_POST['id'];
    }
    $jeux = $pdo->getJeux($_SESSION['idV']);
    if (empty($jeux)){
        $titre = "Aucun Jeux";
        $texte = "Ce vendeur n'a encore rien mis en vente";
        $vueChoisie = 'v_aucunJeux';
    }
    else {
        $listeJeux = $pdo->listeJeux($jeux, $_SESSION['idV']);
        $vueChoisie = 'v_visualiserJeux';
    }
}
else {
    $id = $pdo->getId($_SESSION['pseudo']);
    $jeux = $pdo->getJeux($id['num']);
    if (empty($jeux)){
        $titre = "Aucun Jeux";
        $texte = "Veuillez ajouter des jeux";
        $vueChoisie = 'v_aucunJeux';
    }
    else {
        $listeJeux = $pdo->listeJeux($jeux, $id['num']);
        $vueChoisie = 'v_visualiserJeux';
    }
}
