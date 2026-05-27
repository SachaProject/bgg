<?php

/**
 * Outil pour logger facilement des informations
 *
 * @author sylvain
 */
class MakeLog {

    private $filename;
    private $suffixe = '.log';
    private $path;
    private $fullname;
    private $mode;
    private $msgErreur;
    private $CRLF = "\r\n";
    private $format = "Y-m-d H:i:s ";
    private $estErreur = false;
    private $messageErreur = 'Pas initialisé';

    const APPEND = "a";
    const WRITE = "w";

    /**
     * Constructeur 
     * un fichier log ouvert en mode "a" cumule les messages d'une éxécution sur l'autre
     * en mode "w" initialise à vide le fichier à chaque exécution
     * @param $name : le nom du fichier sans le suffixe .log qui sera ajouter
     * @param $path : le chemin du fichier si différent de "./" 
     * @param $mode : par défaut en mode 'a'ppend, peut être en mode re'w'rite
     * @param $msgErreur : affiche un préfixe au log pour distinguer la ligne en cas d'erreur
     */
    public function __construct($name, $path = "./log/", $mode = "a", $msgErreur = "### ERREUR") {
        $this->filename = $name;
        // on vérifie si le chemin est correctement formé
        if (substr($path, -1) === '/') {
            $this->path = $path;
        } else {
            $this->path = $path . '/';
        }
        if ($this->estRInscriptible()) {// si on peut écrire dans le répertoire
            $this->filename =$this->chercherNomFichier();
            $this->fullname = $this->path.$this->filename;
            $this->mode = $mode;
            $this->msgErreur = $msgErreur;
            // initialise le fichier log
            $this->creerNouveauFichier();
        } else {// on ne peut pas écrire dans le répertoire
            $this->estErreur = true;
            $this->messageErreur = '### ERREUR - Le dossier ' . $this->path . " n'est pas accessible en écriture.";
        }
    }

    // destructeur
    public function __destruct() {
        
    }

    /**
     * vérifie que le chemin d'accès au fichier est autorisé en écriture
     * @return boolean
     */
    public function estRepertoireInscriptible() {
        return !$this->estErreur;
    }

    private function estRInscriptible() {
        return is_writable($this->path);
    }


    /**
     * ajoute une entrée dans le fichier log
     * 
     * @param type $message : message à enregistrer
     * @param type $estErreur : affiche le message '### ERREUR' si vrai
     */
    public function ajouterLog($message, $estErreur = false) {
        if ($this->estRepertoireInscriptible()) {
            $date = new DateTime();
            $msg = $date->format($this->format);
            if ($estErreur) {// message en erreur
                $msg .=$this->msgErreur;
            }
            $msg .= $message;
            // on ouvre, écrit et on ferme
            $fp = fopen($this->fullname, $this->mode);
            $nouverr = $msg . $this->CRLF;
            fputs($fp, $nouverr);
            fclose($fp);
        } else {
            echo $this->messageErreur;
        }
    }

    private function creerNouveauFichier() {
        fopen($this->fullname, $this->mode);
        chmod($this->fullname, 0777);
    }

    private function chercherNomFichier() {
        $date = new DateTime();
        $complement = '000';
        $nom = $this->filename . $date->format('Ym');
        $fin = false;
        for ($i = 0; !$fin; $i++) {
            $nomTest = $nom . $complement . $i . $this->suffixe;
            if (is_file($this->path . $nomTest)) // s'il existe en tant que fichier
                if (is_writable($this->path . $nomTest)) // est-il autorisé en écriture ?
                    if (filesize($this->path . $nomTest) < 10000000) // reste-t-il de la place ?
                        $fin = true; // on écrit dedans
                    else // on passe au suivant
                        ;
                else // on passe au suivant
                    ;
            else // il n'existe pas  : on va le créer
                $fin = true; 

            // on gère le préfixe de zéros 
            if (999 === $i) {
                $complement = '';
            } elseif (99 === $i) {
                $complement = '0';
            } elseif (9 === $i) {
                $complement = '00';
            }
        }
        return $nomTest;
    }

}
