<?php

include_once $PATH . 'inc/class.MakeLog.php';

/**
 * Modèle du projet : permet d'accéder aux données de la BD
 * La classe est munie d'un outil pour logger les requêtes
 *
 * @author sylvain
 * @date janvier-février 2016
 */
class Modele {

    // préfixe de toutes les tables
    public static $prefixe;
    // classe technique permettant d'accéder au SGBD
    private static $monPdo;
    // pointeur sur moi-même (pattern singleton)
    private static $moi = null;
    // active l'enregistrement des logs
    private $modeDebug = true;
    private $monLog;

    /**
     * Constructeur privé, crée l'instance de PDO qui sera sollicitée
     * pour toutes les méthodes de la classe
     */
    private function __construct($serveur, $bdd, $user, $mdp, $pprefixe) {
        self::$prefixe = $pprefixe;
        self::$monPdo = new PDO($serveur . ';' . $bdd, $user, $mdp);
        self::$monPdo->query("SET CHARACTER SET utf8");
        // initialise le fichier log
        $this->monLog = new MakeLog("erreurSQL", "./log/", MakeLog::APPEND);
    }

    public function __destruct() {
        self::$monPdo = null;
    }

    /**
     * Fonction statique qui crée l'unique instance de la classe
     * Appel : $instancePdoTrombi = self::getPdoTrombi();
     * @return l'unique objet de la classe PdoTrombi
     */
    public static function getModele() {
        if (null === self::$moi) {
            include_once('config/config.php');
            $serveur = $typeBaseDeDonnees . ':host=' . $serveurBaseDeDonnees;
            $bdd = 'dbname=' . $nomBDD;
            self::$moi = new Modele($serveur, $bdd, $user, $mdp, $prefixe);
        }
        return self::$moi;
    }

    // enregistre la dernière requête faite dans un fichier log
    private function logSQL($sql, $tab = []) {
        if ($this->modeDebug) {
            $texte = implode(',', $tab);
            $this->monLog->ajouterLog($sql . $texte);
        }
    }

    /* renvoie le grain de sel */

    public function getSel() {
        return $this->SEL;
    }

    /** renvoie les informations sur un utilisateur dont le pseudo est passé en paramètre
     * 
     * @param type $name : pseudo de l'utilisateur
     * @return type toutes les informations sur un utilisateur
     */
    public function getInfoUtil($name) {
        //$sql="select num, pseudo,  mdp,  tsDerniereCx from ".self::$prefixe."user where pseudo='".$name."'";
        $sql = "select num, pseudo,  mdp, tsDerniereCx from " . self::$prefixe . "user where pseudo= ?";
        $sth = self::$monPdo->prepare($sql);
        $sth->execute(array($name));
        $this->logSQL($sql);
        //$rs = self::$monPdo->query($sql);

        $ligne = $sth->fetch();
        return $ligne;
    }

    /** met à jour la dernière connexion/activité d'un utilisateur
     * 
     * @param type $num : id de l'utilisateur
     */
    public function setDerniereCx($num) {
        $date = new DateTime();
        //$sql="update ".self::$prefixe."util set tsDerniereCx ='".$date->format('Y-m-d H:i:s')."' where num=".$num;
        $sql = "update " . self::$prefixe . "user set tsDerniereCx = ? where num= ?";
        $sth = self::$monPdo->prepare($sql);
        $sth->execute(array($date->format('Y-m-d H:i:s'), $num));
        $this->logSQL($sql);
    }

    /** insère un nouvel utilisateur dans la base
     * 
     */
    // TODO : Pour le moment, on ajoute que le pseudo et le mdp
    // il faut aussi enregistrer les autres propriétés
    public function setNouveauUtil($pseudo, $mdp) {
        $sql = "insert into " . self::$prefixe . "user (pseudo, mdp) values ('" . $pseudo . "','" . $mdp . "')";
        $this->logSQL($sql);
        $sql = "insert into " . self::$prefixe . "user (pseudo, mdp) values (?,?)";
        $sth = self::$monPdo->prepare($sql);
        $sth->execute(array($pseudo, $mdp));
        return $sth;
    }

    /*
     * Formulaire de changement de mot de passe
     * Vérifie que l'e'ancien mot de passe saisi est le bon
     */

    public function verifierAncienMdP($pseudo, $mdp) {
        $sql = "SELECT count(*) as nb FROM " . self::$prefixe . "user where pseudo= ? and mdp=?";
        $this->logSQL($sql . " " . $pseudo . " " . $mdp);
        $sth = self::$monPdo->prepare($sql);
        $sth->execute(array($pseudo, $mdp));
        $result = $sth->fetch();
        $this->logSQL($result['nb']);
        return $result['nb'];
    }

    /*
     * Formulaire de changement de mot de passe
     * modifie le mot de passe
     */

    public function setMdP($pseudo, $mdp, $ancien) {
        //$jour = new DateTime();
        $sql = "UPDATE " . self::$prefixe . "user set mdp= ? where pseudo= ? and mdp=?";
        $this->logSQL($sql . $pseudo . " " . $mdp);
        $sth = self::$monPdo->prepare($sql);
        $sth->execute(array($mdp, $pseudo, $ancien));
        $result = $sth->fetch();
        return $result;
    }


    //addJeu($id, $infoJeu['name'], $infoJeu['image'], $infoJeu['description'], $prix)
    public function addJeu($id, $name, $image, $description, $prix, $etat, $num) {
        if (!$this->jeuPresent($id)){
            $sql = "insert into " . self::$prefixe . "jeux (id_jeux,libelle,image,description) values (?,?,?,?)";
            $this->logSQL($sql . " " . $id . " " . $name . " " . $image . " " . $description);
            $sth = self::$monPdo->prepare($sql);
            $result = $sth->execute([$id, $name, $image, $description]);
            if (!$result){
                return $result;
            }
        }

        $sql = "insert into " . self::$prefixe . "vente (num,id_jeux,prix,etat) values (?,?,?,?)";
        $this->logSQL($sql . " " . $num['num'] . " " . $id . " " . $prix . " " . $etat);
        $sth = self::$monPdo->prepare($sql);
        $result2 = $sth->execute([$num['num'],$id, $prix, $etat]);
        return $result2;
    }
    
    public function ventePresente($id,$num){
        $sql = "select id_jeux from " . self::$prefixe . "vente where id_jeux = ? and num = ?";
        $this->logSQL($sql);
        $sth = self::$monPdo->prepare($sql);
        $sth->execute([$id, $num]);
        $result = $sth->fetch();
        if (empty($result) || $result === False){
            $verif = false;
        }
        else {
            $verif = true;
        }
        return $verif;
    }
    
    public function jeuPresent($id){
        $sql = "select id_jeux from " . self::$prefixe . "jeux where id_jeux=?";
        $this->logSQL($sql);
        $sth = self::$monPdo->prepare($sql);
        $sth->execute([$id]);
        $result = $sth->fetch();
        if (empty($result) || $result === False){
            $verif = false;
        }
        else {
            $verif = true;
        }
        return $verif;
    }
    
    public function getJeux($id){
        $sql = "select id_jeux from " . self::$prefixe . "vente where num=?";
        $this->logSQL($sql);
        $sth = self::$monPdo->prepare($sql);
        $sth->execute([$id]);
        $result = $sth->fetchAll();
        return $result;
    }
    
    public function getId($pseudo){
        $sql = "select num from " . self::$prefixe . "user where pseudo=?";
        $this->logSQL($sql);
        $sth = self::$monPdo->prepare($sql);
        $sth->execute([$pseudo]);
        $result = $sth->fetch();
        return $result;
    }
    public function getSuper($pseudo){
        $sql = "select super from " . self::$prefixe . "user where pseudo=?";
        $this->logSQL($sql);
        $sth = self::$monPdo->prepare($sql);
        $sth->execute([$pseudo]);
        $result = $sth->fetch();
        return $result;
    }
    
    public function listeJeux($jeux, $num) {
    $result = [];
    $nbJeux = count($jeux);
    for ($i=0;$i<$nbJeux;$i++) {
        $jeuId = $jeux[$i];
        $sql = "SELECT libelle, image, prix, etat FROM " . self::$prefixe . "jeux as j join " . self::$prefixe . "vente as v on v.id_jeux = j.id_jeux WHERE v.id_jeux = ? and num = ?";
        $this->logSQL($sql);
        $sth = self::$monPdo->prepare($sql);
        $sth->execute([$jeuId['id_jeux'], $num]);
        $jeu = $sth->fetch(PDO::FETCH_ASSOC);

        if ($jeu) {
            $result[] = $jeu;
        }
    }

    return $result;
    }
    
    public function getVendeurs() {
        $sql = "select num, pseudo from " . self::$prefixe . "user where super = 0";
        $this->logSQL($sql);
        $sth = self::$monPdo->prepare($sql);
        $sth->execute();
        $result = $sth->fetchAll();
        return $result;
    }

}
