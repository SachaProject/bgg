<?php addLog('vues/v_visualiserJeux.php'); ?>

<?php
$elementsParPage = 18;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$totalJeux = count($listeJeux);
$totalPages = ceil($totalJeux / $elementsParPage);

$debut = ($page - 1) * $elementsParPage;

$jeuxPage = array_slice($listeJeux, $debut, $elementsParPage);
?>

<div class="container">
    <div class="row">
        <?php $compteur = 0; ?>
        <?php foreach ($jeuxPage as $unJeu) : ?>
            <div class="col-md-2 mb-4">
                <div class="card h-100 shadow-sm d-flex flex-column">
                    <img src="<?= $unJeu['image'] ?>" class="card-img-top" style="max-height:150px; width:100%; object-fit:cover;" alt="Image de <?= $unJeu['libelle'] ?>">
                    <div class="card-body d-flex flex-column justify-content-end p-2">
                        <h6 class="card-title text-center mb-1" style="font-size: 0.9rem;">
                            <?= $unJeu['libelle'] ?>
                        </h6>
                        <div class="text-center" style="font-size: 0.9rem;">
                            Prix : <?= $unJeu['prix'] ?>
                        </div>
                        <div class="text-center" style="font-size: 0.9rem;">
                            Etat : <?= $unJeu['etat'] ?>
                        </div>
                    </div>
                </div>
            </div>

            <?php if (($compteur + 1) % 6 == 0) : ?>
                </div><div class="row">
            <?php endif; ?>
            <?php $compteur++; ?>
        <?php endforeach; ?>
    </div>

    <?php if ($totalPages > 1) : ?>
        <nav aria-label="Pagination jeux">
            <ul class="pagination justify-content-center mt-4">
                <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="index.php?uc=voirJeu&page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>

