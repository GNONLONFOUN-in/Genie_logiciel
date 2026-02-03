<?php
// models/Produit.php

require_once __DIR__ . '/../core/Database.php';

class Produit {
    public static function allByFamille($idFamille) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT DISTINCT p.* 
                               FROM produit p
                               JOIN achat a ON a.id_produit = p.id_produit
                               WHERE a.id_famille = ?
                               ORDER BY p.nom_produit');
        $stmt->execute([$idFamille]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function all() {
        $pdo = Database::getInstance();
        $stmt = $pdo->query('SELECT * FROM produit ORDER BY nom_produit');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function create($nom) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('INSERT INTO produit (nom_produit) VALUES (?)');
        return $stmt->execute([$nom]);
    }
}
