<?php addLog('vues/v_listclasseur.php');


function getNouveauClasseur() {
    $styleAjouter = '{"icon":"fa fa-folder-plus"}';
    $styleAjouter = " data-jstree='" . $styleAjouter . "' ";
    $styleVoir = '{"icon":"fa fa-folder"}';
    $styleVoir = " data-jstree='" . $styleVoir . "' ";
    $ajoutjeu = "<li " . $styleAjouter . "><a  class='' href='index.php?uc=ajouterJeu&num=classeur&e=0'  title='Ajouter un jeu a vendre'>Ajouter un jeu</a></li>";
    $voirjeu = "<li " . $styleVoir . "><a  class='' href='index.php?uc=voirJeu&num=classeur&e=0'  title='Vos jeux'>Voir vos jeux</a></li>";
    return $ajoutjeu . $voirjeu;
}

if ($_SESSION['super'] === '0'){
    echo getNouveauClasseur();
}
