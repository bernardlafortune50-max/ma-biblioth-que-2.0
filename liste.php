<?php
// 1. Toujours démarrer la session au tout début
require_once 'connexion.php';
require_once 'validation.php';
$titre_page = "liste";
include 'header.php';

// Si l'utilisateur n'est pas connecté, on le renvoie vers la page de connexion
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// 2. Vérifier si l'utilisateur est connecté, sinon retour à la case départ

// 3. Connexion directe et sécurisée à la base de données
try {

    // 4. Exécution de la requête pour récupérer la liste
    $resultat = $pdo->query("SELECT * FROM lecteurs");
} catch (Exception $e) {
    die('Erreur technique : ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
      <title>Liste des Lecteurs</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
    <link rel="stylesheet" href="style.css">
    <style>
        /* Un petit ajout pour styliser proprement la barre utilisateur */
        .user-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #536980;
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #040b10;
        }
        .btn-deconnexion {
            color: #e74c3c;
            text-decoration: none;
            font-weight: bold;
        }
        .btn-deconnexion:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="user-bar">
        <span>Connecté en tant que : <strong><?= htmlspecialchars($_SESSION['user_prenom'] . ' ' . 
        $_SESSION['user_nom']) ?></strong> 👋</span>
        <a href="deconnexion.php" class="btn-deconnexion">Se déconnecter</a>
    </div>

   
    
    <table class="table-lecteurs">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lecteurs as $lecteur): ?>
<tr>
    <td><?php echo htmlspecialchars((string)$lecteur['id']); ?></td>
    <td><?php echo htmlspecialchars($lecteur['nom']); ?></td>
    <td><?php echo htmlspecialchars($lecteur['prenom']); ?></td>
    <td><?php echo htmlspecialchars($lecteur['email']); ?></td>
    <td>
        <a href="index.php?action=details&id=<?php echo $lecteur['id']; ?>" class="btn-details" style="
            display: inline-block;
            background-color: #2ecc71;
            color: white;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            font-size: 14px;
            margin-right: 5px;
        ">Détails</a>

        <a href="index.php?action=modifier&id=<?php echo $lecteur['id']; ?>" class="btn-modifier" style="
            display: inline-block;
            background-color: #3498db;
            color: white;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            font-size: 14px;
        ">Modifier</a>
    </td>
</tr>
<?php endforeach; ?>
 
</body>
</html>


<main class="container" style="margin-top: 50px;">
    <h2>Liste des lecteurs enregistrés</h2>

    <div style="margin-top: 20px;">
        <table border="1" cellpadding="10" cellspacing="0" style="width:100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($lecteurs)): ?>
                    <?php foreach ($lecteurs as $lecteur): ?>
                        <tr>
                            <td><?= htmlspecialchars((string)$lecteur['id']) ?></td>
                            <td><?= htmlspecialchars($lecteur['nom']) ?></td>
                            <td><?= htmlspecialchars($lecteur['prenom']) ?></td>
                            <td><?= htmlspecialchars($lecteur['email']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center; color: #888;">Aucun lecteur enregistré pour le moment.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>
<footer>
   <a href="index.php?action=supprimer&id=<?php echo $lecteur['id']; ?>" 
       onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce lecteur ?');" 
       class="btn-supprimer" style="
        display: inline-block;
        background-color: #e74c3c;
        color: white;
        padding: 6px 12px;
        text-decoration: none;
        border-radius: 4px;
        font-weight: bold;
        font-size: 14px;
    ">Supprimer</a>
        <p>&copy; <?php echo date('Y');?> - Mon Projet Web de Bibliothèque</p>
    </footer>
