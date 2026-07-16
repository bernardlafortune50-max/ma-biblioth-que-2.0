<?php
// 1. Démarrer la session pour pouvoir y stocker l'utilisateur
session_start();

$erreur = null;

// 2. Traiter le formulaire lorsqu'on clique sur "Se connecter"
if (isset($_POST['connexion'])) {
    $email = trim($_POST['email'] ?? '');

    if (!empty($email)) {
        try {
            // Connexion directe et sécurisée à la base de données
            $bdd = new PDO('mysql:host=localhost;dbname=ma_biblioteque;charset=utf8', 'root', 'Tchepe2004@');
            $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // On cherche si un lecteur possède cet email dans la base de données
            $stmt = $bdd->prepare("SELECT * FROM lecteurs WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Création des variables de session avec les données de la base
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_nom'] = $user['nom'];
                $_SESSION['user_prenom'] = $user['prenom'];

                // Connexion réussie ! On redirige vers la liste
                header('Location: liste.php');
                exit();
            } else {
                $erreur = "Aucun utilisateur trouvé avec cette adresse email.";
            }
        } catch (Exception $e) {
            $erreur = "Erreur technique : " . $e->getMessage();
        }
    } else {
        $erreur = "Veuillez saisir votre adresse email.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion à la Bibliothèque</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container" style="max-width: 450px; margin: 100px auto;">
    <h2>Connexion Espace Bibliothèque</h2>
    <p>Entrez votre adresse email pour accéder à la liste.</p>

    <?php if ($erreur): ?>
        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
            <?= htmlspecialchars($erreur) ?>
        </div>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <div class="form-group" style="margin-bottom: 15px;">
            <input type="email" name="email" placeholder="Votre adresse email (ex: josestanleyorelus29@gmail.com)" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
        </div>
        
        <button type="submit" name="connexion" class="btn-modifier" style="width: 100%; padding: 10px; cursor: pointer;">
            Se connecter
        </button>
    </form>
</div>

</body>
</html>