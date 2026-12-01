
<?php

class Avertissement {
    private $id;
    private $date;
    private $motif;
    private $pieceJointe;
    private $employe_id;

    public function __construct(
        $id,
        $date,
        $motif,
        $pieceJointe,
        $employe_id
    ) {
        $this->id = $id;
        $this->date = $date;
        $this->motif = $motif;
        $this->pieceJointe = $pieceJointe;
        $this->employe_id = $employe_id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function setDate($date) {
        $this->date = $date;
    }

    public function setMotif($motif) {
        $this->motif = $motif;
    }

    public function setPieceJointe($pieceJointe) {
        $this->pieceJointe = $pieceJointe;
    }

    public function setEmployeId($employe_id) {
        $this->employe_id = $employe_id;
    }

    public function getId() {
        return $this->id;
    }

    public function getDate() {
        return $this->date;
    }

    public function getMotif() {
        return $this->motif;
    }

    public function getPieceJointe() {
        return $this->pieceJointe;
    }

    public function getEmployeId() {
        return $this->employe_id;
    }
}
