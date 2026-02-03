<?php
// views/achat/liste.php
?>
<h2>Historique des achats</h2>

<a href="index.php?controller=achat&action=ajouter">Ajouter un achat</a>

<?php if (empty($achats)): ?>
    <p>Aucun achat pour le moment.</p>
<?php else: ?>
<table border="1" cellpadding="5">
    <tr>
        <th>Date</th>
        <th>Produit</th>
        <th>Prix</th>
    </tr>
    <?php foreach ($achats as $a): ?>
        <tr>
            <td><?= htmlspecialchars($a['date_achat']) ?></td>
            <td><?= htmlspecialchars($a['nom_produit']) ?></td>
            <td><?= htmlspecialchars($a['prix']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>
