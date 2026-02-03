<?php
// views/achat/ajouter.php
?>
<h2>Ajouter un achat</h2>

<?php if (!empty($message)): ?>
    <p style="color:green;"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post">
    <label>Produit :</label><br>
    <select name="id_produit" required>
        <option value="">-- Choisir --</option>
        <?php foreach ($produits as $p): ?>
            <option value="<?= $p['id_produit'] ?>">
                <?= htmlspecialchars($p['nom_produit']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Date d'achat :</label><br>
    <input type="date" name="date_achat" required><br><br>

    <label>Prix :</label><br>
    <input type="number" step="0.01" name="prix" required><br><br>

    <button type="submit">Enregistrer</button>
</form>
