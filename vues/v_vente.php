<?php addLog('vues/v_vente.php'); ?>
<?php if (isset($messageErreur)) : ?>
    <div class="alert alert-danger" role="alert">
        <?= $messageErreur ?>
    </div>
<?php endif; ?>
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8 bg-light p-4 rounded shadow-sm">

            <fieldset>
                <div class="row align-items-center mb-4">
                    <div class="col-md-4 text-center">
                        <img src="<?= htmlspecialchars($infoJeu['image']) ?>" 
                             alt="Image du jeu : <?= htmlspecialchars($infoJeu['name']) ?>" 
                             class="img-fluid rounded">
                    </div>
                    <div class="col-md-8">
                        <h1 class="h3 mb-2"><?= htmlspecialchars($infoJeu['name']) ?></h1>
                        <h2 class="h5 text-muted mb-3"><?= htmlspecialchars($infoJeu['type']) ?></h2>

                        <!-- Description du jeu -->
                        <?php
                        $maxLength = 300;

                        if (strlen($infoJeu['description']) > 300) {
                            $description = substr(html_entity_decode($infoJeu['description']), 0, 300) . '...';
                        }
                        ?>
                        <p class="text-secondary" style="font-size: 0.95rem;">
                            <?= nl2br(htmlspecialchars($description)) ?>
                        </p>
                    </div>
                </div>

                <form method="post" action="index.php?uc=mettre_vente" class="form-horizontal">
                    <div class="mb-3">
                        <label for="prix" class="form-label fw-semibold">Prix demandé :</label>
                        <input type="number" name="prix" id="prix" class="form-control" placeholder="Ex : 25" required>
                    </div>
                    <div class="mb-4">
                        <label for="etat" class="form-label fw-semibold">État du jeu :</label>
                        <select name="etat" id="etat" class="form-select" required>
                            <option value="" disabled selected>Choisissez l’état</option>
                            <option value="mauvais">Mauvais</option>
                            <option value="correct">Correct</option>
                            <option value="bon">Bon état</option>
                            <option value="comme_neuf">Comme neuf</option>
                        </select>
                    </div>
                    <div class="text-end">
                        <button type="submit" name="valider" class="btn btn-primary">
                            Mettre en vente
                        </button>
                    </div>
                </form>
            </fieldset>

        </div>
    </div>
</div>