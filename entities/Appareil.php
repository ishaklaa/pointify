
<?php

class Appareil {
    private $id;
    private $credentialId;
    private $clePubliqueWebAuthn;
    private $statut;
    private $dateEnregistrement;
    private $employe_id;

    public function __construct(
        $id,
        $credentialId,
        $clePubliqueWebAuthn,
        $statut,
        $dateEnregistrement,
        $employe_id
    ) {
        $this->id = $id;
        $this->credentialId = $credentialId;
        $this->clePubliqueWebAuthn = $clePubliqueWebAuthn;
        $this->statut = $statut;
        $this->dateEnregistrement = $dateEnregistrement;
        $this->employe_id = $employe_id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function setCredentialId($credentialId) {
        $this->credentialId = $credentialId;
    }

    public function setClePubliqueWebAuthn($clePubliqueWebAuthn) {
        $this->clePubliqueWebAuthn = $clePubliqueWebAuthn;
    }

    public function setStatut($statut) {
        $this->statut = $statut;
    }

    public function setDateEnregistrement($dateEnregistrement) {
        $this->dateEnregistrement = $dateEnregistrement;
    }

    public function setEmployeId($employe_id) {
        $this->employe_id = $employe_id;
    }

    public function getId() {
        return $this->id;
    }

    public function getCredentialId() {
        return $this->credentialId;
    }

    public function getClePubliqueWebAuthn() {
        return $this->clePubliqueWebAuthn;
    }

    public function getStatut() {
        return $this->statut;
    }

    public function getDateEnregistrement() {
        return $this->dateEnregistrement;
    }

    public function getEmployeId() {
        return $this->employe_id;
    }
}
