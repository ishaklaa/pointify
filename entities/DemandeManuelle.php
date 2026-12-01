
<?php

class DemandeManuelle {
    private $id;
    private $motif;
    private $heureDemande;
    private $decision;
    private $dateDecision;
    private $commentaire;
    private $utilisateur_id;

    public function __construct(
        $id,
        $motif,
        $heureDemande,
        $decision,
        $dateDecision,
        $commentaire,
        $utilisateur_id
    ) {
        $this->id = $id;
        $this->motif = $motif;
        $this->heureDemande = $heureDemande;
        $this->decision = $decision;
        $this->dateDecision = $dateDecision;
        $this->commentaire = $commentaire;
        $this->utilisateur_id = $utilisateur_id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function setMotif($motif) {
        $this->motif = $motif;
    }

    public function setHeureDemande($heureDemande) {
        $this->heureDemande = $heureDemande;
    }

    public function setDecision($decision) {
        $this->decision = $decision;
    }

    public function setDateDecision($dateDecision) {
        $this->dateDecision = $dateDecision;
    }

    public function setCommentaire($commentaire) {
        $this->commentaire = $commentaire;
    }

    public function setUtilisateurId($utilisateur_id) {
        $this->utilisateur_id = $utilisateur_id;
    }

    public function getId() {
        return $this->id;
    }

    public function getMotif() {
        return $this->motif;
    }

    public function getHeureDemande() {
        return $this->heureDemande;
    }

    public function getDecision() {
        return $this->decision;
    }

    public function getDateDecision() {
        return $this->dateDecision;
    }

    public function getCommentaire() {
        return $this->commentaire;
    }

    public function getUtilisateurId() {
        return $this->utilisateur_id;
    }
}
