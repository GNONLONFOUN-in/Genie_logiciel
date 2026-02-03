<?php
// models/Famille.php

require_once __DIR__ . '/../core/Database.php';

class Famille {
    public static function findByEmail($email) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM famille WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($nom, $email, $motDePasse) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('INSERT INTO famille (nom_famille, email, mot_de_passe) VALUES (?, ?, ?)');
        return $stmt->execute([$nom, $email, $motDePasse]);
    }
}
