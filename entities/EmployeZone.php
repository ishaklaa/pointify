
<?php

class EmployeZone {
    private $id;
    private $employe_id;
    private $zone_id;

    public function __construct($id, $employe_id, $zone_id) {
        $this->id = $id;
        $this->employe_id = $employe_id;
        $this->zone_id = $zone_id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function setEmployeId($employe_id) {
        $this->employe_id = $employe_id;
    }

    public function setZoneId($zone_id) {
        $this->zone_id = $zone_id;
    }

    public function getId() {
        return $this->id;
    }

    public function getEmployeId() {
        return $this->employe_id;
    }

    public function getZoneId() {
        return $this->zone_id;
    }
}
