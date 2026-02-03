<?php
// controllers/AchatController.php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Achat.php';
require_once __DIR__ . '/../models/Produit.php';

class AchatController extends Controller {

    private function checkAuth() {
        if (!isset($_SESSION['famille'])) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }
    }

    public function historique() {
        $this->checkAuth();
        $idFamille = $_SESSION['famille']['id'];
        $achats = Achat::historiqueByFamille($idFamille);

        $this->render('achat/liste', [
            'achats' => $achats,
            'content' => 'achat/liste.php'
        ]);
    }

    public function ajouter() {
        $this->checkAuth();
        $idFamille = $_SESSION['famille']['id'];
        $produits = Produit::all();
        $message = '';
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idProduit = $_POST['id_produit'] ?? '';
            $dateAchat = $_POST['date_achat'] ?? '';
            $prix = $_POST['prix'] ?? '';

            if ($idProduit === '' || $dateAchat === '' || $prix === '') {
                $error = "Tous les champs sont obligatoires";
            } else {
                if (Achat::create($idFamille, $idProduit, $dateAchat, $prix)) {
                    $message = "Achat enregistré";
                } else {
                    $error = "Erreur lors de l'enregistrement";
                }
            }
        }

        $this->render('achat/ajouter', [
            'produits' => $produits,
            'message' => $message,
            'error' => $error,
            'content' => 'achat/ajouter.php'
        ]);
    }
}
