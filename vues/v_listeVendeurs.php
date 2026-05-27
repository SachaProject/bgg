<?php addLog('vues/v_listeVendeurs.php');?>

<div class="container mt-4">
    <h3>Liste des vendeurs</h3>
    <ul class="list-group">
        <?php foreach ($listeVendeurs as $vendeur) : ?>
            <li class="list-group-item">
                <form action="index.php?uc=voirJeu" method="post" class="m-0 p-0">
                    <input type="hidden" name="id" value="<?= $vendeur['num'] ?>">
                    <button type="submit" class="btn btn-link p-0 text-decoration-none">
                        <?= $vendeur['pseudo'] ?>
                    </button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
