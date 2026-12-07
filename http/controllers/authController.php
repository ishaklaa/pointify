<?php

use pointify\repositories\UtilisateurRepository;
use pointify\services\AuthService;
use Firebase\JWT\JWT;
namespace pointify\http\controllers;


class UtilisateurController {
    private $utilisateurRepo;
    private $authService;
    public function __construct(){
        $this->utilisateurRepo = new UtilisateurRepository();
        $this->authService = new AuthService();
    }

    public function index(){
        header('Content-Type: application/json');
        echo json_encode($this->utilisateurRepo->findAll());
    }
    public function create(array $data)
    {
        $id = $this->authService->createUser($data);
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(['id' => $id]);
    }
    public function update(int $id, array $data)
    {
        try {
            $this->authService->updateUser($id, $data);
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(['message' => 'Utilisateur modifié']);
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
    public function delete(int $id){
        try {
            $this->authService->deleteUser($id);
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(['message' => 'Utilisateur supprimé']);
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
   

    public function authenticate(string $email, string $password)
    {
        header('Content-Type: application/json');

        try {
            $user = $this->authService->authenticate($email, $password);

            $now = time();
            $payload = [
                'iat'  => $now,
                'exp'  => $now + 3600,          
                'sub'  => $user['id'],
                'role' => $user['role_id'],
            ];

            $token = JWT::encode($payload, $_ENV['JWT_SECRET'], 'HS256');

            http_response_code(200);
            echo json_encode(['token' => $token]);
        } catch (RuntimeException $e) {
            http_response_code(401);
            echo json_encode(['error' => 'Email ou mot de passe incorrect']);
        }
    }
}