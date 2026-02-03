<?php
// controllers/StatsController.php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Achat.php';

class StatsController extends Controller {

    private function checkAuth() {
        if (!isset($_SESSION['famille'])) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }
    }

    public function topProduit() {
        $this->checkAuth();
        $idFamille = $_SESSION['famille']['id'];
        $top = null;
        $error = '';

        $dateDebut = $_POST['date_debut'] ?? '';
        $dateFin   = $_POST['date_fin'] ?? '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($dateDebut === '' || $dateFin === '') {
                $error = "Les deux dates sont obligatoires";
            } else {
                $top = Achat::topProduit($idFamille, $dateDebut, $dateFin);
                if (!$top) {
                    $error = "Aucun produit trouvé sur cette période";
                }
            }
        }

        $this->render('stats/top_produit', [
            'top' => $top,
            'error' => $error,
            'content' => 'stats/top_produit.php'
        ]);
    }

    public function bilan() {
        $this->checkAuth();
        $idFamille = $_SESSION['famille']['id'];
        $bilan = null;
        $error = '';

        $dateDebut = $_POST['date_debut'] ?? '';
        $dateFin   = $_POST['date_fin'] ?? '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($dateDebut === '' || $dateFin === '') {
                $error = "Les deux dates sont obligatoires";
            } else {
                $bilan = Achat::bilan($idFamille, $dateDebut, $dateFin);
            }
        }

        $this->render('stats/bilan', [
            'bilan' => $bilan,
            'error' => $error,
            'content' => 'stats/bilan.php'
        ]);
    }
}
