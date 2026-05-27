<?php addLog('vues/v_lesParties.php');
?>  <?php  
  $lesPartiesMisEnForme = metEnFormeJoueur($lesParties);
  $nbPartie = count($lesPartiesMisEnForme);
  echo $nbPartie.pluriel($nbPartie,' partie').pluriel($nbPartie,' jouée');
  ?>
<div class='row'>
    <div class="col-2 list-group-item-secondary">début</div>
    <div class="col-2 list-group-item-secondary"> durée en min </div>
    <div class="col-8 list-group-item-secondary">joueurs</div>
    <?php
    
    
    foreach ($lesPartiesMisEnForme as $unePartie) {
        switch ($unePartie['idtype']) {
            case $_GLOBAL['coop']: $couleur = 'list-group-item-success';
                break;
            case $_GLOBAL['comp']: $couleur = 'list-group-item-primary';
                break;
            case $_GLOBAL['semi']: $couleur = 'list-group-item-info';
                break;
        }
        $maFin = new DateTime($unePartie['fin']);
        $monDebut = new DateTime((new DateTime($unePartie['fin']))->sub(new DateInterval('PT' . $unePartie['duree'] . 'M'))->format('H:i:s'));
        echo '<div class="col-2 ' . $couleur . '">'
        . '<a href="index.php?uc=supprimer&num=' . $unePartie['idpartie']
        . '" id="idp' . $unePartie['idpartie'] . '">'
        . '<span class="fas fa-trash list-group-item-danger" ></span></a>'
        . $monDebut->format(' H:i') . '</div>'
        . '<div class="col-2 ' . $couleur . '"> ' . $unePartie['duree'] . ' min </div>'
        . '<div class="col-8 ' . $couleur . '">' . $unePartie['nomjoueur'] . '</div>';
    }
    ?>
</div>

<?php

// fonction appelée pour mettre en forme le résultat de getLesPArties
function metEnFormeJoueur($tab) {
    $result = [];
    $partie = "";
    $i = 0;
    foreach ($tab as $ligne) {
        if ($partie !== $ligne["idpartie"]) {  // pas la même partie donc nouvelle ligne
            $i++;
            $result[$i]['duree'] = $ligne["duree"];
            $result[$i]['fin'] = $ligne["fin"];
            $result[$i]['idtype'] = $ligne["idtype"];
            $result[$i]['idpartie'] = $ligne["idpartie"];
             $result[$i]['nomjoueur']="";
            $partie = $ligne["idpartie"];
        } else {
            $result[$i]['nomjoueur'].=", ";
        }
        $nom = $ligne['nomjoueur'];
        if ('1' === $ligne["rang"]) {
            $nom = '<span class="vainqueur">' . $ligne["nomjoueur"] . '</span> ';
        }
        $result[$i]['nomjoueur'].= $nom . ' (' . $ligne["score"] . ')';
    }
    return $result;
}
