<?php
// controllers/ProduitController.php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Produit.php';

class ProduitController extends Controller {

    private function checkAuth() {
        if (!isset($_SESSION['famille'])) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }
    }

    public function liste() {
        $this->checkAuth();
        $produits = Produit::all();
        $this->render('produit/liste', [
            'produits' => $produits,
            'content' => 'produit/liste.php'
        ]);
    }

    public function ajouter() {
        $this->checkAuth();
        $message = '';
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom_produit'] ?? '');
            if ($nom === '') {
                $error = "Le nom du produit est obligatoire";
            } else {
                if (Produit::create($nom)) {
                    $message = "Produit ajouté";
                } else {
                    $error = "Erreur lors de l'ajout";
                }
            }
        }

        $this->render('produit/ajouter', [
            'message' => $message,
            'error' => $error,
            'content' => 'produit/ajouter.php'
        ]);
    }
}
