<?php addLog('controleurs/c_login.php');
?><?php

$texteNav = "";
$vueChoisie='v_login';
$titre="Connectez-vous";
if ($num === 'in') {// on se connecte
    $login = "";
    $mdp = "";

    if (isset($_POST['login']) && isset($_POST['password'])) {
        $login = clean($_POST['login']);
        $mdp = clean($_POST['reponse']);
        $pdo = Modele::getModele();
        if ($rep = $pdo->getInfoUtil($login)) {// si j'ai une réponse du modèle
            if (Session::login($login, $mdp, $rep['pseudo'], $rep['mdp'])) {
                $_SESSION['pseudo'] = $rep['pseudo'];
                if ($login === "debug")
                    $_SESSION['debug'] = "text";
                $_SESSION['tsDerniereCx'] = $rep['tsDerniereCx'];
                $_SESSION['numUtil'] = $rep['num'];
                setcookie("interrupteur", "on");
                $texteNav = "Vous êtes connecté." ;
                $pdo->setDerniereCx($rep['num']);
                
            } else {// mauvais mot de passe ?
                $texteNav = "Connexion refusée".$mdp ;
            }
        } else {// utilisateur inconnu
            $texteNav = "Connexion refusée" ;        
        }
    } else {
        // première connexion
    }
} else /* ($num === 'out') */ {
    addLog( 'après login : '.$texteNav.'/');
    logout();
    $texteNav = "Vous êtes déconnecté.";
    setcookie("interrupteur", "off", time() - 3600, '/'); // expire directement

}





