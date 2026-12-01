
<?php

class Horaire {
    private $id;
    private $joursTravailles = [];
    private $heureDebut;
    private $reposHebdo = [];
    private $entreprise_id;

    public function __construct(
        $id,
        $joursTravailles,
        $heureDebut,
        $reposHebdo,
        $entreprise_id
    ) {
        $this->id = $id;
        $this->joursTravailles = $joursTravailles;
        $this->heureDebut = $heureDebut;
        $this->reposHebdo = $reposHebdo;
        $this->entreprise_id = $entreprise_id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function setJoursTravailles($joursTravailles) {
        $this->joursTravailles = $joursTravailles;
    }

    public function setHeureDebut($heureDebut) {
        $this->heureDebut = $heureDebut;
    }

    public function setReposHebdo($reposHebdo) {
        $this->reposHebdo = $reposHebdo;
    }

    public function setEntrepriseId($entreprise_id) {
        $this->entreprise_id = $entreprise_id;
    }

    public function getId() {
        return $this->id;
    }

    public function getJoursTravailles() {
        return $this->joursTravailles;
    }

    public function getHeureDebut() {
        return $this->heureDebut;
    }

    public function getReposHebdo() {
        return $this->reposHebdo;
    }

    public function getEntrepriseId() {
        return $this->entreprise_id;
    }
}
