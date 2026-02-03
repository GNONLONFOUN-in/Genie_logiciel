<?php
// views/stats/top_produit.php
?>
<h2>Top produit</h2>

<?php if (!empty($error)): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post">
    <label>Date début :</label><br>
    <input type="date" name="date_debut" required><br><br>

    <label>Date fin :</label><br>
    <input type="date" name="date_fin" required><br><br>

    <button type="submit">Calculer</button>
</form>

<?php if (!empty($top)): ?>
    <h3>Résultat</h3>
    <p>Produit : <?= htmlspecialchars($top['nom_produit']) ?></p>
    <p>Nombre d'achats : <?= htmlspecialchars($top['nb_achats']) ?></p>
<?php endif; ?>
