<?php
// initialisations du projet
require_once $PATH . 'inc/class.Session.php';
require_once $PATH . 'inc/class.Modele.php';
Session::init();
$_GLOBAL['titre'] = "BGG 2025";
if (empty($_SESSION['log'])) {
    $_SESSION['log'] = new MakeLog("Log", "./log/", MakeLog::APPEND);
}
addLog('include inc/fonction.php');
// constantes 
define("EOL", "<br />\n"); // fin de ligne html et saut de ligne
define("EL", "\n"); //  saut de ligne 
// instanciation du modèle PDO
$pdo = Modele::getModele($PATH);
$tabJour = array("lundi ", "mardi ", "mercredi ", "jeudi ", "vendredi ");
$tabMois = array("janvier", "février", "mars", "avril", "mai", "juin", "juillet", "août", "septembre", "octobre", "novembre", "décembre");
$_SESSION['debug'] = "hidden";
// dossier des uploads
$DOSSIERUPLOAD = 'upload/';
$IMAGEINCONNUE = $DOSSIERUPLOAD . '00000000/00000000.jpg'; //$this->path.'/inconnu.jpg'
// augmenter le nombre de fichiers télécharger max
ini_set('max_file_uploads', 300); // 300 à optimiser si besoin
if (empty($_SESSION['etape'])) {
    $_SESSION['etape'] = 0;
}
// constantes type de jeu
$_GLOBAL['coop'] = 1;
$_GLOBAL['semi'] = 3;
$_GLOBAL['comp'] = 2;

//
//
// TODO effacer le mode debug
//$_SESSION['debug']="text";

function addLog2($texte){
    $fichier=$_SESSION['log'];
    $fichier->ajouterLog($texte);
}

function addLog(string $message): void {
    $time = date('Y-m-d H:i:s');

    // Si la session n'est pas démarrée, essaie de la démarrer (silencieusement)
    if (session_status() === PHP_SESSION_NONE) {
        @session_start(); // @ pour éviter warning si les headers ont déjà été envoyés
    }

    // Si on a un objet de log dans la session, on l'utilise
    if (!empty($_SESSION['log']) && is_object($_SESSION['log'])) {
        try {
            // Si la méthode peut lancer une exception, on la récupère
            $_SESSION['log']->ajouterLog("[$time] " . $message);
            return;
        } catch (Throwable $e) {
            // en cas d'erreur, on bascule sur le fallback file log
        }
    }

    // Fallback : écrire dans un fichier de logs
    // Ajuste le chemin selon ton arborescence ; le dossier logs doit être accessible en écriture
    $logDir = __DIR__ . '/../logs';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0755, true);
    }
    $logFile = $logDir . '/app.log';
    $entry = "[$time] " . $message . PHP_EOL;
    @file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
}



function afficheMessages($texteNav, $titre = '') {
    if (!empty($texteNav)) {
        ?>
        <div class="container margegauche petitcontainer" id="infos">
            <div class="alert alert-info " >
                <button type="button" class="close">&times;</button>
                <h4><?php echo $titre; ?></h4> <?php
                echo $texteNav;
                ?>
            </div>  
        </div>
        <?php
    }
}

function clean($texte) {
    return (htmlspecialchars(trim($texte)));
}

function cleanaff($texte) {//utf8_decode
    return stripslashes(htmlspecialchars(trim($texte)));
}

/*
 * déconnecte l'utilisateur et redirige le traitement sur la page menu
 */

function logout2() {
    Session::logout();
    unset($_SESSION['pseudo']);
    $_SESSION['debug'] = "hidden";
    unset($_SESSION['tsDerniereCx']);
    unset($_SESSION['numUtil']);
    unset($_SESSION['nc']);
    unset($_SESSION['nt']);
    unset($_SESSION['nomclasseur']);
    unset($_SESSION['nomtrombi']);    
}
function logout() {
    // Supprime toutes les variables de session
    $_SESSION = [];

    // Si le cookie de session existe, on le supprime aussi
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }

    // Détruit la session côté serveur
    session_destroy();

    // Supprime tous les cookies restants (ce que tu voulais faire)
    foreach ($_COOKIE as $nom => $valeur) {
        setcookie($nom, '', time() - 3600, '/');
        unset($_COOKIE[$nom]);
    }   
}

/*
 * Renvoie le mot $mot au pluriel s'il y a lieu de l'être
 */

function pluriel($n, $mot) {
    if ($n > 1) {
        return $mot . 's';
    }
    return $mot;
}

/*
 * renvoie la date $d au format jj mois-en-toutes-lettres aaaa en français
 * $d peut être de format string ou DateTime
 */

function dateFrancais($d) {
    if (get_class($d) !== "DateTime") {
        $uneDate = new DateTime($d);
    } else {
        $uneDate = $d;
    }
    $tabMois = array("janvier", "février", "mars", "avril", "mai", "juin", "juillet", "août", "septembre", "octobre", "novembre", "décembre");
    return $uneDate->format(" d ") . $tabMois[$uneDate->format("m") - 1] . $uneDate->format(" Y ");
}

/* fonctions pour importer un fichier */

function formaterNomFichier($fichier) {
    //On formate le nom du fichier ici...
    $fichier = strtr($fichier, 'ÀÁÂÃÄÅÇÈÉÊËÌÍÎÏÒÓÔÕÖÙÚÛÜÝàáâãäåçèéêëìíîïðòóôõöùúûüýÿ', 'AAAAAACEEEEIIIIOOOOOUUUUYaaaaaaceeeeiiiioooooouuuuyy');
    return preg_replace('/([^.a-z0-9]+)/i', '-', $fichier);
}

function tailleOk($taille) {
    global $tailleMaxi;
    return $taille <= $tailleMaxi;
}

function creerDossier($dossier) {
    $erreur = "";
    $ilyaerreur = false;
    if (!file_exists($dossier)) {// le répertoire n'existe pas : on va le créer
        if (!mkdir($dossier, 0777, true)) {// erreur de création
            $erreur = "Impossible de créer le répertoire destination.";
            $ilyaerreur = true;
        }
    } elseif (is_file($dossier)) {// un fichier porte le même nom
        $erreur = "Le répertoire de destination existe déjà, mais ce n'est pas un répertoire.";
        $ilyaerreur = true;
    }
    if ($ilyaerreur) {
        return $erreur;
    } else {
        return true;
    }
}

function importerUnFichierImage($fileName, $idFichier, $dossier, $numDest, $dest, $numEleve, $nt, $nc) {
    global $pdo;
    $ilyaerreur = false;
    /* script upload d'après http://antoine-herault.developpez.com/tutoriels/php/upload/ */
    $fichier = basename($fileName);
    $extension = strtolower(strrchr($fileName, '.'));
    $extensions = ['.png', '.gif', '.jpg', '.jpeg']; // création de tableaux nouvelle syntaxe
    $erreur = "Vous devez uploader un fichier de type png, gif, jpg ou jpeg";
    //Début des vérifications de sécurité...
    if (!in_array($extension, $extensions)) { //Si l'extension n'est pas dans le tableau  
        $ilyaerreur = true;
    }
    if (!tailleOk(filesize($idFichier))) {
        $erreur = "Le fichier est trop gros.";
        $ilyaerreur = true;
    }
    $rep = creerDossier($dossier . $dest);
    if (is_string($rep)) {
        $erreur = $rep;
        $ilyaerreur = true;
    }
    if (!$ilyaerreur) { //S'il n'y a pas d'erreur, on enregistre le fichier dans la BD 
        $fichier = formaterNomFichier($fichier);
        //on enregistre le fichier dans la BD
        $numFich = $pdo->setFichier($fichier, $extension, $numDest, $numEleve, $nt, $nc);
        if (false === $numFich) {//erreur lors de l'accès à la BD
            $erreur = "Impossible d'enregistrer le fichier dans la BD";
            $ilyaerreur = true;
        } else {
            $numFich = dec2hex($numFich);
        }
    }
    if (!$ilyaerreur) { //S'il n'y a toujours pas d'erreur, on uploade
        if (move_uploaded_file($idFichier, $dossier . $dest . "/" . $numFich . $extension)) { //Si la fonction renvoie TRUE, c'est que ça a fonctionné...
            $message = $numFich . " Fichier : " . $fichier . " : Upload effectué avec succès ! Nouveau nom : " . $dossier . $dest . "/" . $numFich . $extension;
        } else { //Sinon (la fonction renvoie FALSE).
            $message = "00000000 - Fichier : " . $fichier . " : Echec de l'upload !";
        }
    } else {
        $message = "00000000 - Le téléchargement s'est mal passé car : " . $erreur;
    }
    return $message;
}

/* * **** 
 * retourne l'année en cours modifiée par le paramètre $delta
 */

function getYear($delta = 0) {
    $d = getdate();
    $annee = $d['year'] + $delta;
    return $annee;
}

/*
 * retourne la chaine convertit en UTF par défaut. sinon renvoie la chaine initiale
 */

function iso2utf8($str, $isISO = true) {
    if ($isISO)
        return utf8_encode($str);
    return $str;
}

/** converti un entier en hexa sur 8 chiffres
 * 
 * @param type $n
 * @return string de 8 caractères
 */
function dec2hex($n) {
    $num = dechex($n);
    $lim = 8;
    return (strlen($num) >= $lim) ? $num : zeropad("0" . $num, $lim);
}

function zeropad($num, $lim) {
    return (strlen($num) >= $lim) ? $num : zeropad("0" . $num, $lim);
}

function couperNom($nom) {
    $l = 14;
    $retour[0] = $nom;
    if (strlen($nom) > $l) {
        $pieces = explode(" ", $nom);
        $nb = count($pieces);
        $retour[0] = $pieces[0];
        $j = 0;
        for ($i = 1; $i < $nb; $i++) {
            if (strlen($retour[$j] . " " . $pieces[$i]) > $l) {
                $j++;
                $retour[$j] = $pieces[$i];
            } else {
                $retour[$j] .= " " . $pieces[$i];
            }
        }
    }
    return implode("<br/> ", $retour);
}
function getJeu ($id){
    $API_Lien = "https://boardgamegeek.com/xmlapi2/thing?id=";
    $API = $API_Lien . $id;

    $curl = curl_init();

    curl_setopt_array($curl, [
      CURLOPT_URL => $API,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => "",
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 30,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => "GET",
      CURLOPT_POSTFIELDS => "",
      CURLOPT_HTTPHEADER => ["Authorization: Bearer 653e8936-cc37-4f73-bf9f-204a32f84150"],
    ]);

    $response = curl_exec($curl);
    $err = curl_error($curl);

    curl_close($curl);

    if ($err) {
        echo "cURL Error #:" . $err;
    }
    $xml = simplexml_load_string($response);

    if (!$xml) {
        return ["error" => "Impossible de parser la réponse XML"];
    }

    $item = $xml->item;

    $type = (string) $item['type'];
    $name = '';
    
    foreach ($item->name as $n) {
        if ((string)$n['type'] === 'primary') {
            $name = (string) $n['value'];
            break;
        }
    }

    $image = (string) $item->image;
    $description = (string) $item->description;

    return [
        "type" => $type,
        "name" => $name,
        "image" => $image,
        "description" => $description
    ];
}


function recherche($nom, $type) {
    $searchUrl = "https://boardgamegeek.com/xmlapi2/search?query=" . urlencode($nom);
    if (!empty($type)) {
        $searchUrl .= "&type=" . urlencode($type);
    }

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => $searchUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_CUSTOMREQUEST => "GET",
        CURLOPT_HTTPHEADER => ["Authorization: Bearer 653e8936-cc37-4f73-bf9f-204a32f84150"],
    ]);

    $searchResponse = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if ($err || !$searchResponse || strpos(trim($searchResponse), '<?xml') !== 0) {
        return [];
    }

    $searchXml = simplexml_load_string($searchResponse);
    if ($searchXml === false || !isset($searchXml->item)) {
        return [];
    }

    $ids = [];
    $nomMap = [];

    $count = 0;
    foreach ($searchXml->item as $item) {
        if ($count >= 20) break;
        $id = (string) $item['id'];
        $nomJeu = (string) $item->name['value'];
        $ids[] = $id;
        $nomMap[$id] = $nomJeu;
        $count++;
    }

    if (empty($ids)) {
        return [];
    }

    $thingUrl = "https://boardgamegeek.com/xmlapi2/thing?id=" . implode(',', $ids);

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => $thingUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_CUSTOMREQUEST => "GET",
        CURLOPT_HTTPHEADER => ["Authorization: Bearer 653e8936-cc37-4f73-bf9f-204a32f84150"],
    ]);

    $thingResponse = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if ($err || !$thingResponse || strpos(trim($thingResponse), '<?xml') !== 0) {
        return [];
    }

    $thingXml = simplexml_load_string($thingResponse);
    if ($thingXml === false || !isset($thingXml->item)) {
        return [];
    }

    $resultats = [];
    foreach ($thingXml->item as $item) {
        $id = (string) $item['id'];
        $typeJeu = (string) $item['type'];
        $nomJeu = $nomMap[$id] ?? 'Nom inconnu';
        $image = (string) $item->image;
        $thumbnail = (string) $item->thumbnail;

        $resultats[] = [
            'id' => $id,
            'type' => $typeJeu,
            'nom' => $nomJeu,
            'image' => $image,
            'thumbnail' => $thumbnail,
        ];
    }

    return $resultats;
}
