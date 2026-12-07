<?php

use pointify\entities\Utilisateur;
namespace pointify\mappers;

class UtilisateurMapper {

   public static function dbRowtoUtilisateur($row){
     $user = new Utilisateur();
     $user->setId($row["id"]);
     $user->setNom($row["nom"]);
     $user->setEmail($row["email"]);
     $user->setStatut($row["statut"]);
     $user->setRole_id($row["role_id"]);
     $user->setPassword($row["password"]);

     return $user;
   }
   
}