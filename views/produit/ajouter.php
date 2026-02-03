<?php
// views/produit/ajouter.php
?>
<h2>Ajouter un produit</h2>

<?php if (!empty($message)): ?>
    <p style="color:green;"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post">
    <label>Nom du produit :</label><br>
    <input type="text" name="nom_produit" required><br><br>
    <button type="submit">Enregistrer</button>
</form>
