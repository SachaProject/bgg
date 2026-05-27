<?php addLog('vues/v_lesJoueurs.php');
?>
<div>


    <button class="nav-item btn btn-primary my-2 my-sm-0" data-toggle="modal" data-backdrop="false" href="#formulairePartie">Nouvelle Partie</button>
    <div class="form-group margegauche" id="lesjoueurs">  
        <?php foreach ($lesJoueurs as $unJoueur) { ?>
            <div class="checkbox">
                <label for="checkboxes-<?php echo $unJoueur['idJ']; ?>">
                    <input name="<?php echo $unJoueur['nomjoueur'] ?>" id="checkboxes-<?php echo $unJoueur['idJ']; ?>" value="<?php echo $unJoueur['idJ']; ?>" type="checkbox">
                    <?php
                    echo $unJoueur['nomjoueur']
                    . ' <span class="badge badge-pill badge-info">'
                    . $unJoueur['scoretotal'] . '</span> '
                    . '<a href="#formulaireJoueur" data-id="'
                    . $unJoueur['idJ'] . '" data-nom="' . $unJoueur['nomjoueur']
                    . '" data-naiss="' . $unJoueur['datenaiss']
                    . '" data-sexe="' . $unJoueur['sexe']
                    . '" class=" " data-toggle="modal" data-backdrop="false">'
                    . '<span class="edition" >Edit</span></a>';
                    ?> 
                </label>
            </div>
        <?php } ?>
    </div>

    <div class="modal fade" id="formulairePartie">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title push-left">Nouvelle Partie </h4>
                    <button type="button" class="close" data-dismiss="modal">x</button>

                </div>
                <div class="modal-body">
                    <form action="index.php?uc=nouveau&num=partie" method="post">
                        <div class="form-group">
                            <label class="col-md-8 control-label" for="radios">Type</label>
                            <div class="col-md-8 radio-inline"> 
                                <label class="radio-inline" for="radios-10">
                                    <input name="radios" id="radios-10" value="1"  type="radio">
                                    coopératif (ex. Pandémie)
                                </label> 
                                <label class="radio-inline" for="radios-11">
                                    <input name="radios" id="radios-11" value="2" checked="checked" type="radio">
                                    compétitif (ex. Dominion, Agricola)
                                </label>
                                <label class="radio-inline" for="radios-12">
                                    <input name="radios" id="radios-12" value="3" type="radio">
                                    semi-coopératif (ex. Room 25)
                                </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="duree">durée</label>
                            <input type="text" class="form-control" name ="duree" id="duree" required placeholder="durée en minute">
                        </div>
                        <div class="form-group">
                            <label for="finjeu">fin du jeu</label>
                            <input type="text" class="form-control" name ="finjeu" id="findujeu" 
                                   placeholder="heure de la fin de la partie" required
                                   value="<?php
                                   $d = new DateTime();
                                   echo $d->format("Y-m-d H:i")
                                   ?>">
                        </div>
                        <div id="uljoueur" class="form-row col-12 container-fluid ">
                            C'est là qu'on met les joueurs dynamiquement

                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-default" data-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-primary ">Envoyer</button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
