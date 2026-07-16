<?php
require_once ("connexion.php");

function e($v){ 
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
     } 
$nom = trim($_POST['nom'] ?? ''); 
$email = trim($_POST['email'] ?? ''); 

$erreurs = []; 
if ($nom === '' || mb_strlen($nom) < 5 || mb_strlen($nom) > 30) { 
$erreurs['nom'] = 'Nom invalide (5 à 30 caractères).'; 
} 
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) { 
$erreurs['email'] = 'Email invalide.'; 
} 

?> 
<!doctype html> 
<html lang="fr"> 
<head> 
  <meta charset="utf-8"> 
  <meta name="viewport" content="width=device-width, initial-scale=1"> 
  <title>Résultat de recherche</title> 
  <link rel="stylesheet" href="style.css"> 
</head> 
<body> 
<div class="container"> 
  <div class="card"> 
    <h1>Résultat </h1> 
 
    <?php if (!empty($erreurs)): ?> 
      <div class="alert error"> 
        <strong>Erreurs détectées :</strong> 
        <ul> 
          <?php foreach ($erreurs as $err): ?> 
            <li><?= e($err) ?></li> 
          <?php endforeach; ?> 
        </ul> 
      </div> 
      <p><a class="btn" href="formulaire.php">Retour au formulaire</a></p> 
 
    <?php else: ?> 
      <div class="alert ok">Données valides     </div> 
 
      <div class="kv"> 
        <div><strong>Nom</strong></div><div><?= e($nom) ?></div> 
        <div><strong>Email</strong></div><div><?= e($email) ?></div> 
        
      </div> 
 
      <p class="hint"><small> Statut : Vos données ont été correctement enregistrer !</small></p> 
      <p> 
        <a class="btn" href="formulaire.php">Inscrit</a> 
        <a class="btn secondary" href="index.php">Accueil</a> 
      </p> 
    <?php endif; ?> 
  </div> 
</div> 
</body> 
</html> 
<h1>Résultats</h1>

        <?php if (!empty($erreurs)): ?>
            <div class="alert error" style="background-color: #fab1a0; color: #d63031; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                <p><strong>Veuillez corriger les erreurs suivantes :</strong></p>
                <ul>
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?= e($erreur) ?></li>
                    <?php endforeach; ?>
                </ul>
                <a class="btn" href="formulaire.php" style="display:inline-block; margin-top:10px;">Retour au formulaire</a>
            </div>

        <?php else: ?>
            <div class="alert success" style="background-color: #55efc4; color: #00b894; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                <p><strong>Félicitations !</strong> Les données ont été validées avec succès.</p>
            </div>

            <div class="recap" style="background: #f1f2f6; padding: 15px; border-radius: 4px;">
                <p><strong>Nom saisi :</strong> <?= e($nom) ?></p>
                <p><strong>Email saisi :</strong> <?= e($email) ?></p>
            </div>
            
            <a class="btn" href="liste.php" style="display:inline-block; margin-top:20px; background-color: #3498db; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px;">Voir la liste</a>
        <?php endif; ?>

    </div> </div> </body>
</html>
