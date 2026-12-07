
<?php

namespace pointify\services;

use pointify\repositories\UtilisateurRepository;
use InvalidArgumentException;
use RuntimeException;

class AuthService
{
    private UtilisateurRepository $utilisateurRepository;

    public function __construct(UtilisateurRepository $utilisateurRepository)
    {
        $this->utilisateurRepository = $utilisateurRepository;
    }

   

    public function getUserById(int $id): array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException("Identifiant invalide");
        }

        $user = $this->utilisateurRepository->findById($id);

        if (!$user) {
            throw new RuntimeException("Utilisateur introuvable");
        }

        unset($user['password']);

        return $user;
    }

    public function createUser(array $data): int
    {
        $nom = trim($data['nom'] ?? '');
        $email = strtolower(trim($data['email'] ?? ''));
        $password = $data['password'] ?? '';

        if ($nom === '') {
            throw new InvalidArgumentException("Le nom est obligatoire");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Email invalide");
        }

        if (mb_strlen($password) < 8) {
            throw new InvalidArgumentException("Le mot de passe doit contenir au moins 8 caractères");
        }

        if ($this->utilisateurRepository->findByEmail($email) !== null) {
            throw new InvalidArgumentException("Cet email existe déjà");
        }

        $user = [
            'nom'      => $nom,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'statut'   => 'actif',          
            'role_id'  => self::DEFAULT_ROLE_ID,
        ];

        try {
            return $this->utilisateurRepository->create($user);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new InvalidArgumentException("Cet email existe déjà");
            }
            throw $e;
        }
    }

    public function updateUser(int $id, array $data): bool
    {
        $this->getUserById($id);

        if (empty(trim($data['nom'] ?? ''))) {
            throw new InvalidArgumentException("Le nom est obligatoire");
        }

        if (!filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Email invalide");
        }

        $existingUser = $this->utilisateurRepository->findByEmail($data['email']);

        if ($existingUser && (int) $existingUser['id'] !== $id) {
            throw new InvalidArgumentException("Cet email est déjà utilisé");
        }

        return $this->utilisateurRepository->update($id, $data);
    }

    public function deleteUser(int $id): bool
    {
        $this->getUserById($id);

        return $this->utilisateurRepository->delete($id);
    }

    public function authenticate(string $email, string $password): array
    {
        $user = $this->utilisateurRepository->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            throw new RuntimeException("Email ou mot de passe incorrect");
        }

        if ($user['statut'] !== 'ACTIF') {
            throw new RuntimeException("Ce compte est désactivé");
        }

        unset($user['password']);

        return $user;
    }
}
