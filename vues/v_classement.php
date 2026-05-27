<div class="container-fluid col-10">
    <div class=" mt-3 ">
        <h2><?php echo $titre; ?></h2>        
    </div>
    <div class ="row">
        <div class="col-1">
            rang
        </div>
        <div class="col-4">
            nom
        </div>
        <div class="col-3">
            score
        </div>
        <div class="col-2">
            temps
        </div>
        <div class="col-2">
            nb de parties
        </div>
        <?php
        //var_dump($leClassement); echo $nc.'((';
        $couleur[0] = "list-group-item-primary";
        $couleur[1] = "list-group-item-secondary";
        $cumulTemps = 0;
        $nbPartie = 0;
        foreach ($leClassement as $key => $uneLigne) {
            $reste = $key % 2;
            ?>
            <div class="col-1 <?php echo $couleur[$reste]; ?>">
                <?php echo $key + 1; ?>
            </div>
            <div class="col-4 <?php echo $couleur[$reste]; ?>">
                <?php echo $uneLigne['nomjoueur'].' ('.floor($uneLigne['age']/365.25).' ans)'; ?>
            </div>
            <div class="col-3 <?php echo $couleur[$reste]; ?>">
                <?php echo $uneLigne['scoretotal']; ?>
            </div>
            <div class="col-2 <?php echo $couleur[$reste]; ?>">
                <?php
                echo $uneLigne['dureetotale'];
                $cumulTemps+=$uneLigne['dureetotale'];
                ?>
            </div>
            <div class="col-2 <?php echo $couleur[$reste]; ?>">
                <?php
                echo $uneLigne['nbpartie'];
                $nbPartie+= $uneLigne['nbpartie'];
                
                ?>
            </div>
            <?php
        }
        ?>
        <div class="col-1">

        </div>
        <div class="col-4">

        </div>
        <div class="col-3">

        </div>
        <div class="col-2">
            <?php
            $nbh = floor($cumulTemps/ 60);
            $reste = $cumulTemps % 60;
            echo 'temps total : ' . $cumulTemps . ' min <br>soit ' . $nbh . ' h ' . $reste . ' min';
            ?>
        </div>
        <div class="col-2">
            <?php
            echo 'nb parties cumulées : ' . $nbPartie;
            ?>
        </div>
    </div>

</div>


