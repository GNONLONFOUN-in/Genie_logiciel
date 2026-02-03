<?php
// models/Achat.php

require_once __DIR__ . '/../core/Database.php';

class Achat {
    public static function create($idFamille, $idProduit, $dateAchat, $prix) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('INSERT INTO achat (id_famille, id_produit, date_achat, prix)
                               VALUES (?, ?, ?, ?)');
        return $stmt->execute([$idFamille, $idProduit, $dateAchat, $prix]);
    }

    public static function historiqueByFamille($idFamille) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT a.*, p.nom_produit
                               FROM achat a
                               JOIN produit p ON p.id_produit = a.id_produit
                               WHERE a.id_famille = ?
                               ORDER BY a.date_achat DESC, a.id_achat DESC');
        $stmt->execute([$idFamille]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function topProduit($idFamille, $dateDebut, $dateFin) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT p.nom_produit, COUNT(*) AS nb_achats
                               FROM achat a
                               JOIN produit p ON p.id_produit = a.id_produit
                               WHERE a.id_famille = ?
                                 AND a.date_achat BETWEEN ? AND ?
                               GROUP BY a.id_produit
                               ORDER BY nb_achats DESC
                               LIMIT 1');
        $stmt->execute([$idFamille, $dateDebut, $dateFin]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function bilan($idFamille, $dateDebut, $dateFin) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT SUM(prix) AS total
                               FROM achat
                               WHERE id_famille = ?
                                 AND date_achat BETWEEN ? AND ?');
        $stmt->execute([$idFamille, $dateDebut, $dateFin]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
