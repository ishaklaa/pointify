
<?php

class JourFerie {
    private $id;
    private $libelle;
    private $date;
    private $entreprise_id;

    public function __construct(
        $id,
        $libelle,
        $date,
        $entreprise_id
    ) {
        $this->id = $id;
        $this->libelle = $libelle;
        $this->date = $date;
        $this->entreprise_id = $entreprise_id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function setLibelle($libelle) {
        $this->libelle = $libelle;
    }

    public function setDate($date) {
        $this->date = $date;
    }

    public function setEntrepriseId($entreprise_id) {
        $this->entreprise_id = $entreprise_id;
    }

    public function getId() {
        return $this->id;
    }

    public function getLibelle() {
        return $this->libelle;
    }

    public function getDate() {
        return $this->date;
    }

    public function getEntrepriseId() {
        return $this->entreprise_id;
    }
}
