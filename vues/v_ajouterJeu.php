<?php addLog('vues/v_ajouterJeu.php'); ?>

<div class="col-10 bg-light">
    <form method="post" action="index.php?uc=ajouterJeu&nc=<?php echo $nc; ?>&e=1" class="form-horizontal">
        <fieldset class="row container-fluid pl-0">
            <div class="form-group col-sm-10">
                <label for="nom">Nom de votre jeu :</label>
                <input type="text" name="nom" id="nom" class="form-control form-control-sm" value="">
            </div>

            <div class="form-group col-sm-6">
                <label for="type_jeu">Type de jeu :</label>
                <select name="type_jeu" id="type_jeu" class="form-control form-control-sm">
                    <option value="">-- Sélectionnez un type --</option>
                    <option value="boardgame">Boardgame</option>
                    <option value="boardgameexpansion">Board Game Expansion</option>
                    <option value="boardgameaccessory">Board Game Accessory</option>
                    <option value="videogame">Jeux Vidéos</option>
                    <option value="rpgitem">JDR Item</option>
                    <option value="rpgissue">JDR Issue</option>
                    <option value="">Tous</option>
                </select>
            </div>

            <div class="form-group col-12 mt-3">
                <input type="submit" value="Rechercher votre jeu" class="btn btn-primary">
            </div>
        </fieldset>
    </form>

        <?php if (isset($jeuxTrouves)) : ?>
        <div class="mt-5">
            <h4>Résultats de votre recherche :</h4>

            <?php if (!empty($jeuxTrouves)) : ?>
        <div class="container">
            <div class="row">
                <?php foreach ($jeuxTrouves as $index => $jeu) : ?>
                    <div class="col-md-2 mb-4">
                        <form action="index.php?uc=mettre_vente" method="POST" style="all: unset;">
                            <input type="hidden" name="id" value="<?= $jeuxTrouves[$index]['id']?>">
                            <button type="submit" style="all: unset; cursor: pointer; width: 100%;">
                                <div class="card h-100 shadow-sm">
                                    <img src="<?= htmlspecialchars($jeu['thumbnail']) ?>" class="card-img-top" alt="Image de <?= htmlspecialchars($jeu['nom']) ?>">
                                    <div class="card-body p-2">
                                        <h6 class="card-title text-center" style="font-size: 0.9rem;">
                                            <?= htmlspecialchars($jeu['nom']) ?>
                                        </h6>
                                    </div>
                                </div>
                            </button>
                        </form>
                    </div>

                    <?php if (($index + 1) % 6 == 0) : ?>
                        </div><div class="row">
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    <?php else : ?>
        <p>Aucun jeu trouvé.</p>
    <?php endif; ?>

    </div>
<?php endif; ?>

</div>
