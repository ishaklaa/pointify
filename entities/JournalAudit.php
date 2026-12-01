
<?php

class JournalAudit {

    private $id;
    private $action;
    private $anciennesValeurs;
    private $nouvellesValeurs;
    private $motif;
    private $date;
    private $utilisateur_id;

  
    public function __construct(
        $id,
        $action,
        $anciennesValeurs,
        $nouvellesValeurs,
        $motif,
        $date,
        $utilisateur_id
    ) {
        $this->id = $id;
        $this->action = $action;
        $this->anciennesValeurs = $anciennesValeurs;
        $this->nouvellesValeurs = $nouvellesValeurs;
        $this->motif = $motif;
        $this->date = $date;
        $this->utilisateur_id = $utilisateur_id;
    }

    
    public function setId($id) {
        $this->id = $id;
    }

    public function setAction($action) {
        $this->action = $action;
    }

    public function setAnciennesValeurs($anciennesValeurs) {
        $this->anciennesValeurs = $anciennesValeurs;
    }

    public function setNouvellesValeurs($nouvellesValeurs) {
        $this->nouvellesValeurs = $nouvellesValeurs;
    }

    public function setMotif($motif) {
        $this->motif = $motif;
    }

    public function setDate($date) {
        $this->date = $date;
    }

    public function setUtilisateurId($utilisateur_id) {
        $this->utilisateur_id = $utilisateur_id;
    }

   
    public function getId() {
        return $this->id;
    }

    public function getAction() {
        return $this->action;
    }

    public function getAnciennesValeurs() {
        return $this->anciennesValeurs;
    }

    public function getNouvellesValeurs() {
        return $this->nouvellesValeurs;
    }

    public function getMotif() {
        return $this->motif;
    }

    public function getDate() {
        return $this->date;
    }

    public function getUtilisateurId() {
        return $this->utilisateur_id;
    }
}
