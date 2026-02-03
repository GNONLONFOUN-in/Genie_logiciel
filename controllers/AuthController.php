<?php
// controllers/AuthController.php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Famille.php';

class AuthController extends Controller {

    public function login() {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $famille = Famille::findByEmail($email);
            if ($famille && $password === $famille['mot_de_passe']) { // à remplacer par password_verify
                $_SESSION['famille'] = [
                    'id' => $famille['id_famille'],
                    'nom' => $famille['nom_famille'],
                    'email' => $famille['email']
                ];
                header('Location: index.php?controller=achat&action=historique');
                exit;
            } else {
                $error = "Identifiants incorrects";
            }
        }

        $this->render('auth/login', ['error' => $error, 'content' => 'auth/login.php']);
    }

    public function logout() {
        session_destroy();
        header('Location: index.php?controller=auth&action=login');
        exit;
    }
}
