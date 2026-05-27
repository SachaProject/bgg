
    <button data-toggle="modal" data-backdrop="false" href="#formulaireJoueur" data-nom="menu"
            class="nav-item text-nowrap btn btn-sm btn-outline-primary my-2 ">Nouveau Joueur</button>
    
    <div class="dropdown">
        <button class="btn btn-sm btn-outline-primary my-2 dropdown-toggle nav-item text-nowrap" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            Classements
        </button>
        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
            <a class="dropdown-item" href="index.php?uc=classement&num=score">par scores</a>
            <a class="dropdown-item" href="index.php?uc=classement&num=temps">par durées</a>
            <a class="dropdown-item" href="index.php?uc=classement&num=nbpartie">par nombre de parties jouées</a>
        </div>
    </div>

<div class="modal fade" id="formulaireJoueur">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title push-left">Nouveau joueur </h4>
                <button type="button" class="close" data-dismiss="modal">x</button>

            </div>
            <div class="modal-body">
                <form action="index.php?uc=nouveau&num=joueur" method="post">
                    <div class="form-group">
                        <label for="nom">Nom</label>
                        <input type="text" class="form-control" name ="nom" id="nom" placeholder="saisissez le nom ou le pseudo du joueur">
                    </div>
                    <div class="form-group">
                        <label for="datenaiss">Date de naissance</label>
                        <input type="date" class="form-control" name="datenaiss" id="datenaiss" placeholder="jj/mm/aaaa">
                        <input type="hidden" class="form-control" name="idjoueur" id="idjoueur" >
                    </div>
                    <div class="form-group">
                        <label class="col-md-4 control-label" for="radios">Genre</label>
                        <div class="col-md-4 radio-inline"> 
                            <label class="radio-inline" for="radios-0">
                                <input name="radios" id="radios-0" value="1" checked="checked" type="radio">
                                Garçon
                            </label> 
                            <label class="radio-inline" for="radios-1">
                                <input name="radios" id="radios-1" value="2" type="radio">
                                Fille
                            </label>
                        </div>
                    </div><div class="modal-footer">
                <button class="btn btn-default" data-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary">Envoyer</button>
            </div>
                    
                </form>
            </div>
            
        </div>
    </div>
</div>


