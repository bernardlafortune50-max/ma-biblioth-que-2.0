<?php
SESSION_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'connexion.php';
require_once 'Usermodel.php';
require_once 'controleur.php';

$titre_page = "Accueil"; 

if (!isset($_SESSION['user_id'])) {
    header ('Location: login.php');
    exit();
}
$action = $_GET['action'] ??'';
switch ($action){
    case 'create':
       handleCreateContact($pdo);
       break;
       case 'list' :
    handleListLecteurs($pdo);
    break;
    case 'details':
        handleDetailsLecteur($pdo);
        break;

        default :
            
$titre_page = "Accueil";
include 'header.php';

?>


    <main>
        <h2>Rechercher un livre</h2>
       
        
        <form action="index.php" method="GET" class="search-form">
            <input type="text" name="query" placeholder="Titre ou auteur..." value="<?php
            echo isset($_GET['query']) ? htmlspecialchars ($_GET['query']) : ''; ?>">
            <button type="submit">Rechercher</button>
        </form>
    
       
    </main>
    
    
   <?php
// 1. Connexion à la base de données (à adapter avec vos identifiants)
try {
    $bdd = new PDO('mysql:host=localhost;
    dbname=ma_biblioteque;
    charset=utf8', 'root', 'Tchepe2004@');
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}

$resultats = [];

// 2. Vérification si une recherche a été lancée
if (isset($_GET['query']) && !empty(trim($_GET['query']))) {
    $recherche = trim($_GET['query']);
    
    // Requête SQL avec LIKE pour chercher dans le titre OU l'auteur
    // Le symbole % permet de trouver le mot n'importe où dans le texte
    $requete = $bdd->prepare("SELECT * FROM livres WHERE titre LIKE :search OR auteur LIKE :search");
    $requete->execute([
        'search' => '%' . $recherche . '%'
    ]);
    
    // Récupération de tous les livres correspondants
    $resultats = $requete->fetchAll(PDO::FETCH_ASSOC);
}
?>
<div class="zone-resultats">
    <?php if (isset($_GET['query'])): ?>
        <h3>Résultats pour : "<?php echo htmlspecialchars($_GET['query']); ?>"</h3>
        
        <?php if (!empty($resultats)): ?>
            <ul class="liste-livres">
                <?php foreach ($resultats as $livre): ?>
                    <li>
                        <strong><?php echo htmlspecialchars($livre['titre']); ?></strong> 
                        par <em><?php echo htmlspecialchars($livre['auteur']); ?></em>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>Aucun livre trouvé pour cette recherche.</p>
        <?php endif; ?>
    <?php endif; ?>
</div>


    
    <script src="script.js"></script>
</body>
</html>


<a href="new_user.php?action=create" style="
    display: inline-block;
    background-color: #3498db;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
    font-family: Arial, sans-serif;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    margin-top: 15px;
">
    Ajouter un lecteur
</a>


<footer>
        <p>&copy; <?php echo date('Y');?> - Mon Projet Web de Bibliothèque</p>
    </footer>
<?php 
      break;
}
?>