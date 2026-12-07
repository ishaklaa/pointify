
<?php

namespace pointify\repositories;

use PDO;
use pointify\mappers\UtilisateurMapper;
use pointify\config\Database;

class UtilisateurRepository
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = Database::connection();
    }

    public function findAll(): array
    {
        $stmt = $this->conn->query(
            "SELECT id, nom, email, statut, role_id, password FROM utilisateurs"
        );
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $users = [];
        foreach ($result as $row){
            $users[] = UtilisateurMapper::dbRowtoUtilisateur($row);
        }
        return $users;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nom, email, password, statut, role_id
             FROM utilisateurs
             WHERE id = :id"
        );

        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        $user = UtilisateurMapper::dbRowtoUtilisateur($row);
        return $user;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nom, email, password, statut, role_id
             FROM utilisateurs
             WHERE email = :email"
        );

        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        $user = UtilisateurMapper::dbRowtoUtilisateur($row);
        return $user;
    }

    public function create(array $data): int
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO utilisateurs (nom, email, password, statut, role_id)
             VALUES (:nom, :email, :password, :statut, :role_id)"
        );

        $stmt->bindParam(':nom', $data['nom'], PDO::PARAM_STR);
        $stmt->bindParam(':email', $data['email'], PDO::PARAM_STR);
        $stmt->bindParam(':password', $data['password'], PDO::PARAM_STR);
        $stmt->bindParam(':statut', $data['statut'], PDO::PARAM_STR);
        $stmt->bindParam(':role_id', $data['role_id'], PDO::PARAM_INT);

        $stmt->execute();

        return (int) $this->conn->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->conn->prepare(
            "UPDATE utilisateurs
             SET nom = :nom,
                 email = :email,
                 statut = :statut,
                 role_id = :role_id,
                 password =:password
             WHERE id = :id"
        );

        $stmt->bindParam(':nom', $data['nom'], PDO::PARAM_STR);
        $stmt->bindParam(':email', $data['email'], PDO::PARAM_STR);
        $stmt->bindParam(':statut', $data['statut'], PDO::PARAM_STR);
        $stmt->bindParam(':role_id', $data['role_id'], PDO::PARAM_INT);
        $stmt->bindParam(':password', $data['password'], PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM utilisateurs WHERE id = :id"
        );

        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
