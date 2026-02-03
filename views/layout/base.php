<?php
// views/layout/base.php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Famille Courses</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <h1>Famille Courses</h1>
    <?php if (isset($_SESSION['famille'])): ?>
        <p>Connecté : <?= htmlspecialchars($_SESSION['famille']['nom']) ?></p>
        <nav>
            <a href="index.php?controller=achat&action=historique">Historique</a> |
            <a href="index.php?controller=achat&action=ajouter">Ajouter achat</a> |
            <a href="index.php?controller=produit&action=liste">Produits</a> |
            <a href="index.php?controller=stats&action=topProduit">Top produit</a> |
            <a href="index.php?controller=stats&action=bilan">Bilan</a> |
            <a href="index.php?controller=auth&action=logout">Déconnexion</a>
        </nav>
    <?php endif; ?>
    <hr>
</header>

<main>
    <?php
    // $content est passé par le controller
    require __DIR__ . '/../' . $content;
    ?>
</main>

</body>
</html>
