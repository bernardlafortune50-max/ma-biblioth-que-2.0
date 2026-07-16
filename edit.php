<?php require_once 'header.php'; ?>

<h1>Modifier le lecteur : <?= htmlspecialchars($lecteurs['nom']) ?></h1>

<!-- Le formulaire pointe vers la même page pour se traiter lui-même -->
<form action="index.php?action=edit&id=<?= $lecteurs['id'] ?>" method="POST" enctype="multipart/form-data">

    <div class="form-group">
        <label for="nom">Nom :</label>
        <!-- On utilise les données du contact pour pré-remplir le champ -->
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($lecteurs['nom']) ?>" required>
        <?php if (isset($errors['nom'])): ?>
            <p class="error-message"><?= htmlspecialchars($errors['nom']) ?></p>
        <?php endif; ?>
    </div>
    <div class="form-group">
        <label for="prenom">prénom :</label>
        <!-- On utilise les données du contact pour pré-remplir le champ -->
        <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($lecteurs['prenom']) ?>" required>
        <?php if (isset($errors['prenom'])): ?>
            <p class="error-message"><?= htmlspecialchars($errors['prenom']) ?></p>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="email">Email :</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($contact['email']) ?>" required>
        <?php if (isset($errors['email'])): ?>
            <p class="error-message"><?= htmlspecialchars($errors['email']) ?></p>
        <?php endif; ?>
    </div>

    <!-- ... Autres champs (téléphone, ville) sur le même modèle ... -->
    
    


    <button type="submit">Mettre à jour</button>
    <a href="index.php">Annuler</a>

</form>
<footer>
        <p>&copy; <?php echo date('Y');?> - Mon Projet Web de Bibliothèque</p>
    </footer>
