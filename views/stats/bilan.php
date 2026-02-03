<?php
// views/stats/bilan.php
?>
<h2>Bilan financier</h2>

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

<?php if (!empty($bilan) && $bilan['total'] !== null): ?>
    <h3>Résultat</h3>
    <p>Total dépensé : <?= htmlspecialchars($bilan['total']) ?></p>
<?php endif; ?>
