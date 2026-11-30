
<?php

class Employe {

    private $id;
    private $utilisateur_id;
    private $matricule;
    private $poste;
    private $typeContrat;
    private $dateEmbauche;
    private $horaire_id;

    
    public function __construct(
        $id,
        $utilisateur_id,
        $matricule,
        $poste,
        $typeContrat,
        $dateEmbauche,
        $horaire_id
    ) {
        $this->id = $id;
        $this->utilisateur_id = $utilisateur_id;
        $this->matricule = $matricule;
        $this->poste = $poste;
        $this->typeContrat = $typeContrat;
        $this->dateEmbauche = $dateEmbauche;
        $this->horaire_id = $horaire_id;
    }

    
    public function setId($id) {
        $this->id = $id;
    }

    public function setUtilisateurId($utilisateur_id) {
        $this->utilisateur_id = $utilisateur_id;
    }

    public function setMatricule($matricule) {
        $this->matricule = $matricule;
    }

    public function setPoste($poste) {
        $this->poste = $poste;
    }

    public function setTypeContrat($typeContrat) {
        $this->typeContrat = $typeContrat;
    }

    public function setDateEmbauche($dateEmbauche) {
        $this->dateEmbauche = $dateEmbauche;
    }

    public function setHoraireId($horaire_id) {
        $this->horaire_id = $horaire_id;
    }

   
    public function getId() {
        return $this->id;
    }

    public function getUtilisateurId() {
        return $this->utilisateur_id;
    }

    public function getMatricule() {
        return $this->matricule;
    }

    public function getPoste() {
        return $this->poste;
    }

    public function getTypeContrat() {
        return $this->typeContrat;
    }

    public function getDateEmbauche() {
        return $this->dateEmbauche;
    }

    public function getHoraireId() {
        return $this->horaire_id;
    }
}
