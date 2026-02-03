<?php
// views/produit/liste.php
?>
<h2>Liste des produits</h2>

<a href="index.php?controller=produit&action=ajouter">Ajouter un produit</a>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Nom</th>
    </tr>
    <?php foreach ($produits as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['id_produit']) ?></td>
            <td><?= htmlspecialchars($p['nom_produit']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
