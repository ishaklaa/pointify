
<?php

class Pointage {
    private $id;
    private $type;
    private $heureServeur;
    private $latitude;
    private $longitude;
    private $precisionM;
    private $methode;
    private $statut;
    private $appareil_id;
    private $zone_id;
    private $employe_id;

    public function __construct(
        $id,
        $type,
        $heureServeur,
        $latitude,
        $longitude,
        $precisionM,
        $methode,
        $statut,
        $appareil_id,
        $zone_id,
        $employe_id
    ) {
        $this->id = $id;
        $this->type = $type;
        $this->heureServeur = $heureServeur;
        $this->latitude = $latitude;
        $this->longitude = $longitude;
        $this->precisionM = $precisionM;
        $this->methode = $methode;
        $this->statut = $statut;
        $this->appareil_id = $appareil_id;
        $this->zone_id = $zone_id;
        $this->employe_id = $employe_id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function setType($type) {
        $this->type = $type;
    }

    public function setHeureServeur($heureServeur) {
        $this->heureServeur = $heureServeur;
    }

    public function setLatitude($latitude) {
        $this->latitude = $latitude;
    }

    public function setLongitude($longitude) {
        $this->longitude = $longitude;
    }

    public function setPrecisionM($precisionM) {
        $this->precisionM = $precisionM;
    }

    public function setMethode($methode) {
        $this->methode = $methode;
    }

    public function setStatut($statut) {
        $this->statut = $statut;
    }

    public function setAppareilId($appareil_id) {
        $this->appareil_id = $appareil_id;
    }

    public function setZoneId($zone_id) {
        $this->zone_id = $zone_id;
    }

    public function setEmployeId($employe_id) {
        $this->employe_id = $employe_id;
    }

    public function getId() {
        return $this->id;
    }

    public function getType() {
        return $this->type;
    }

    public function getHeureServeur() {
        return $this->heureServeur;
    }

    public function getLatitude() {
        return $this->latitude;
    }

    public function getLongitude() {
        return $this->longitude;
    }

    public function getPrecisionM() {
        return $this->precisionM;
    }

    public function getMethode() {
        return $this->methode;
    }

    public function getStatut() {
        return $this->statut;
    }

    public function getAppareilId() {
        return $this->appareil_id;
    }

    public function getZoneId() {
        return $this->zone_id;
    }

    public function getEmployeId() {
        return $this->employe_id;
    }
}
