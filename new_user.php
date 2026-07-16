<?php
require_once 'connexion.php';
require_once 'validation.php';
 $titre_page = "new_user";
include 'header.php';
// Si l'utilisateur n'est pas connecté, on le renvoie vers la page de connexion
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
$errors = $_SESSION['form_errors'] ?? [];
$old_data = $_SESSION['form_data'] ?? [];
unset($_SESSION['form_errors'], $_SESSION['form_data']); // On nettoie la session après usage
?>

<h1>Ajouter un nouveau lecteur</h1>

<form action="index.php?action=create" method="POST" enctype="multipart/form-data" novalidate>
    <div class="form-group">
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($old_data['nom'] ?? '') ?>" required>
        <?php if (isset($errors['nom'])): ?>
            <p class="error-message"><?= htmlspecialchars($errors['nom']) ?></p>
        <?php endif; ?>
    </div>
    <div class="form-group">
        <label for="prenom">prénom :</label>
        <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($old_data['prenom'] ?? '') ?>" required>
        <?php if (isset($errors['prenom'])): ?>
            <p class="error-message"><?= htmlspecialchars($errors['prenom']) ?></p>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="email">Email :</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($old_data['email'] ?? '') ?>" required>
        <?php if (isset($errors['email'])): ?>
            <p class="error-message"><?= htmlspecialchars($errors['email']) ?></p>
        <?php endif; ?>
    </div>
     <button type="submit">Enregistrer</button>
</form>

    <footer>
        <p>&copy; <?php echo date('Y');?> - Mon Projet Web de Bibliothèque</p>
    </footer>