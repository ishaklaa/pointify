
<?php

class Zone {
    private $id;
    private $nom;
    private $latitude;
    private $longitude;
    private $rayonM;
    private $entreprise_id;

    public function __construct(
        $id,
        $nom,
        $latitude,
        $longitude,
        $rayonM,
        $entreprise_id
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->latitude = $latitude;
        $this->longitude = $longitude;
        $this->rayonM = $rayonM;
        $this->entreprise_id = $entreprise_id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function setNom($nom) {
        $this->nom = $nom;
    }

    public function setLatitude($latitude) {
        $this->latitude = $latitude;
    }

    public function setLongitude($longitude) {
        $this->longitude = $longitude;
    }

    public function setRayonM($rayonM) {
        $this->rayonM = $rayonM;
    }

    public function setEntrepriseId($entreprise_id) {
        $this->entreprise_id = $entreprise_id;
    }

    public function getId() {
        return $this->id;
    }

    public function getNom() {
        return $this->nom;
    }

    public function getLatitude() {
        return $this->latitude;
    }

    public function getLongitude() {
        return $this->longitude;
    }

    public function getRayonM() {
        return $this->rayonM;
    }

    public function getEntrepriseId() {
        return $this->entreprise_id;
    }
}
