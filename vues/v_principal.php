<?php
include 'vues/v_entete.php';
addLog('vues/v_principal.php');
if (empty($texteNav))
    $texteNav = "";
addLog('message:' . $texteNav);
?>
<body class="bg-light">
    <!-- barre de menu horizontal -->
    <nav class="navbar fixed-top bg-dark navbar-dark flex-md-nowrap p-0">
        <div class="container-fluid flex-md-nowrap">
            <div class="navbar-header  p-0">

                <span class="navbar-brand">
                    <span class=" pull-left" type="text" data-toggle="collapse-side" 
                          data-target-2=".side-collapse-container"
                          data-target=".side-collapse" id="toggleButton"
                          >
                        <span class="fas fa-toggle-off collapse" id="toggleOff"></span>
                        <span class="fas fa-toggle-on " id="toggleOn"></span>
                    </span>
                    <?php
                    echo $_GLOBAL['titre'];
                    if (!empty($titre)) {
                        echo ' - ' . $titre;
                    }
                    ?>
                </span>
            </div>
            <div class="navbar-right ">
                <ul class="nav">
                    <?php
                    if (Session::isLogged()) {// utilisateur connecté
                        if (!empty($_SESSION['nc'])) { // session choisie
                            include('vues/v_boutonsNavigation.php')
                            ?>

    <?php }
    ?>
                        <li class="nav-item text-nowrap"><a class="nav-link" 
                            href='index.php?uc=accueil&num=in' 
                            title="Retourner à l'accueil <?php echo $_SESSION['pseudo']; ?>"
                            >
                                <i class="fas fa-home"></i></a>
                        </li>                        
                        <li class="nav-item text-nowrap"><a class="nav-link" 
                            href='index.php?uc=login&num=out' title="Déconnexion" >
                                <i class="fas fa-power-off"></i></a></li>
                        <?php
                    } else {
                        ?>
<?php } ?>
                </ul>
            </div>


        </div>
    </nav> 
    <!-- fin barre de menu horizontal -->
    <!-- corps de la page -->
    <div id="wrapper" class="container-fluid">        
        <div class='row'>
            <!-- barre navigation verticale -->
            <div class="side-collapse container" >
                <div class="col-xs-1 col-sm-2 col-md-2 col-lg-2">
                    <?php
                    // inclusion du contenu de la barre de navigation gauche
                    include 'vues/v_ariane.php';
                    ?>
                </div>
            </div>
            <!-- corps principal de la page -->
            <div class='col-xs-11 col-sm-10 col-md-10 col-lg-10 side-collapse-container container out' >
                <div class="row">

                    <?php
                    addLog("avant message " . $texteNav . " /");
                    // s'il y a unessage on l'affiche
                    afficheMessages($texteNav);
                    // on inclut la vue choisie dans le controleur
                    include 'vues/' . $vueChoisie . '.php';
                    ?>                    
                </div>
            </div>
        </div>
    </div>
    <!-- Bootstrap core JavaScript -->
    <script src="https://code.jquery.com/jquery-3.3.1.min.js" ></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js" ></script>
    <!-- jstree JavaScript -->
    <script src="vendor/jstree/jstree.min.js"></script>
    <!-- perso JavaScript -->
    <script language="javascript" src="js/md5.js"></script>
    <script language="javascript" src="js/fonctions.js"></script>
    <script language="javascript" src="js/gestionTreeview.js"></script>
    <script language="javascript" src="js/gestionInterrupteur.js"></script>
    <script language="javascript" src="js/gestionFormulaireNllePartie.js"></script>
    <script  language="javascript">


        /* gère la disparition des alertes (cf fonctions.php) */
        $(function () {
            $("#infos .close").click(function () {
                $("#infos .alert").hide("slow");
            });
        });

        // avertissement avant d'effacer une partie
        $('.fa-trash').on('click', function (e) {
            if (!confirm('Êtes-vous sur de vouloir effacer cette partie ?')) {
                e.preventDefault();
            }
        });
    </script>
<?php addLog("fin v-principal"); ?>
</body>
</html>
