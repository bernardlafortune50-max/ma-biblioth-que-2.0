<?php
require_once 'connexion.php';
require_once 'validation.php';
$titre_page = "formulaire";
include 'header.php';

// Si l'utilisateur n'est pas connecté, on le renvoie vers la page de connexion
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
$resultat = $pdo->query("SELECT * FROM lecteurs");


// On vérifie si l'utilisateur a cliqué sur le bouton de soumission
if (isset($_POST['valider'])) {
    
    try {
        // 1. Connexion propre à la base de données
        $pdo = new PDO('mysql:host=localhost;dbname=ma_biblioteque;charset=utf8', 'root', 'Tchepe2004@');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // 2. Préparation et exécution de l'insertion
        $req = $bdd->prepare("INSERT INTO lecteurs (nom, prenom, email) VALUES (?, ?, ?)");
        $req->execute([
            $_POST['nom'], 
            $_POST['prenom'], 
            $_POST['email']
        ]);
        
        // 3. Redirection automatique vers la liste en cas de succès
        header('Location: liste.php');
        exit();
        
    } catch (PDOException $e) {
        // Gestion de la sécurité si l'adresse email est un doublon
        if ($e->getCode() == 23000) {
            echo "<div style='color:red; font-weight:bold; padding:15px; background-color:#ffebee; border:1px solid red; margin:10px 0;'>Désolé, cet e-mail est déjà utilisé par un autre lecteur !</div>";
        } else {
            echo "<div style='color:red;'>Une erreur est survenue : " . $e->getMessage() . "</div>";
        }
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulaire</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h1>Formulaire d'inscription</h1>
        <p class="hint">Inscrivez-vous sur le site de la Bibliothèque</p>
        
        <form action="formulaire.php" method="POST">
            <div class="form-group">
                <input type="text" id="nom" name="nom" placeholder="Nom" required>
            </div>
            
            <div class="form-group">
                <input type="text" id="prenom" name="prenom" placeholder="Prénom" required>
            </div>
            
            <div class="form-group">
                <input type="email" id="email" name="email" placeholder="Email" required>
            </div>
            
            <button type="submit" name="valider">Ajouter le lecteur</button>
        </form>
    </div>
</div>
 <footer>
        <p>&copy; <?php echo date('Y');?> - Mon Projet Web de Bibliothèque</p>
    </footer>
<script src="script.js"></script>
</body>
</html>
