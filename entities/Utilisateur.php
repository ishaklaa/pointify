<?php 

class Utilisateur {
    private $id;
    private $nom;
    private $email;
    private $password;
    private $statut;
    private $role_id;

    public function __construct($id,$nom,$email,$password,$statut,$role_id){
        $this->id =$id;
        $this->nom = $nom;
        $this->email =$email;
        $this->password = $password;
        $this->statut = $statut;
        $this->role_id = $role_id;
    }

    public function setId($id){
        $this->id = $id;
    }
    public function setNom($nom){
        $this->nom = $nom;
    }
    public function setEmail($email){
        $this->email = $email;
    }
    public function setPassword($password){
        $this->password = $password;
    }
    public function setStatut($statut){
        $this->statut = $statut;
    }
    public function setRole_id($role_id){
        $this->role_id = $role_id;
    }

    public function getId(){
        return $this->id;
    }
    public function getNom(){
        return $this->nom;
    }
    public function getEmail(){
        return $this->email;
        }
    public function getPassword(){
        return $this->password;
        }
    public function getStatut(){
        return $this->statut;
        }
    public function getRole_id(){
        return $this->role_id;
        }

}

