<?php
declare(strict_types=1);

// Inclusion des dépendances
require_once 'Usermodel.php';
require_once 'validation.php'; // Notre fichier de fonctions de validation



// 1. FONCTION POUR AFFICHER LA LISTE
function handleListLecteurs(PDO $pdo): void {
    $lecteurs = getAllLecteurs($pdo);
    $titre_page = "Liste des lecteurs";
    require_once 'liste.php'; 
}

// 2. FONCTION POUR ENREGISTRER UN NOUVEAU LECTEUR
function handleCreateContact(PDO $pdo): void {
    $errors = [];
    $old_data = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // 1. Validation des données
        $errors = validate_lecteurs($_POST); // Assure-toi que cette fonction existe

        if (empty($errors)) {
            $lecteursData = [
                'nom'    => $_POST['nom'] ?? '',
                'prenom' => $_POST['prenom'] ?? '',
                'email'  => $_POST['email'] ?? ''
            ];

            // Appel de la fonction du modèle (avec la bonne majuscule !)
            $success = createLecteurs($pdo, $lecteursData);

            if ($success) {
                // Redirection vers la liste
                header('Location: index.php?action=list');
                exit();
            } else {
                $errors['global'] = "Une erreur est survenue lors de l'enregistrement.";
            }
        } else {
            $old_data = $_POST;
        }
    }

    // Si on arrive ici (premier affichage ou erreurs), on affiche le formulaire
    $titre_page = "Nouveau lecteur";
    require_once 'new_user.php'; 
}
function handleDetailsLecteur(PDO $pdo): void {
    // 1. On récupère l'ID depuis l'URL
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    
    // 2. On récupère les données du lecteur
    $lecteur = getLecteurById($pdo, $id);
    
    // 3. Si le lecteur n'existe pas, on redirige vers la liste
    if (!$lecteur) {
        header('Location: index.php?action=list');
        exit();
    }
    
    $titre_page = "Détails du lecteur - " . htmlspecialchars($lecteur['nom']);
    
    // 4. On affiche la page de détails
    include 'header.php';
    include 'details_user.php'; // On va créer ce fichier juste après !
    include 'footer.php';
}
function handleEditLecteurs(PDO $pdo)
{
    // --- 1. Récupération et validation de l'ID du contact à modifier ---
    $id = $_GET['id'] ?? null;
    if (!$id || !filter_var($id, FILTER_VALIDATE_INT)) {
        // Gérer l'erreur : ID invalide ou manquant
        http_response_code(404);
        echo "Contact non trouvé.";
        return;
    }
    
    // --- 2. Récupérer les données actuelles du contact pour pré-remplir ---
    $lecteurs = getContactById($pdo, (int)$id);
    if ($lecteurs === false) {
        http_response_code(404);
        echo "Contact non trouvé.";
        return;
    }

    // --- 3. Gérer la soumission du formulaire (logique POST) ---
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
        // Validation des données (on réutilise notre fonction de validation)
        $errors = validateContactForm($_POST);
        
        // (Ici, ajouter la logique de gestion de l'upload d'une nouvelle photo)
        // Si une nouvelle photo est uploadée, on supprime l'ancienne
        // et on récupère le chemin de la nouvelle.

        if (empty($errors)) {
            $updatedData = [
                'id' => (int)$id,
                'nom' => $_POST['nom'],
                'prenom' => $_POST['prenom'],
                'email' => $_POST['email']
            ];

            $success = updateLecteurs($pdo, $updatedData);

            if ($success) {
                $_SESSION['flash_message'] = "Le lecteur a été mis à jour avec succès !";
            } else {
                $_SESSION['flash_message'] = "Erreur lors de la mise à jour du lecteur.";
            }

            header('Location: index.php');
            exit();
        } else {
            // S'il y a des erreurs, on recharge la page d'édition
            // Pas besoin de stocker les erreurs en session ici, car on ne redirige pas.
            // La vue sera incluse juste après et aura accès au tableau $errors.
        }
    }

    // --- 4. Afficher le formulaire (logique GET ou si POST a des erreurs) ---
    // La variable $contact contient les données pour pré-remplir.
    // La variable $errors (si elle existe) contient les messages d'erreur.
    require_once 'edit.php';
}
function handleDeleteLecteur(PDO $pdo)
{
    // --- 1. Validation de l'ID ---
    $id = $_GET['id'] ?? null;
    if (!$id || !filter_var($id, FILTER_VALIDATE_INT)) {
        $_SESSION['flash_message'] = "ID de lecteur invalide.";
        header('Location: index.php');
        exit();
    }
    
    // --- 2. Récupérer les informations du contact (surtout pour la photo) ---
    // On réutilise la fonction getContactById que nous avons déjà
    $contact = getLecteurById($pdo, (int)$id);

    if ($lecteurs === false) {
        // Si le contact n'existe pas, on met un message d'erreur et on redirige
        $_SESSION['flash_message'] = "lecteur non trouvé.";
        http_response_code(404);
        header('Location: index.php');
        exit();
    }

    // --- 4. Suppression de l'enregistrement en base de données ---
    $success = deleteLecteur($pdo, (int)$id);

    // --- 5. Création du message flash et redirection ---
    if ($success) {
        $_SESSION['flash_message'] = "Le lecteur a été supprimé avec succès.";
    } else {
        $_SESSION['flash_message'] = "Erreur lors de la suppression du lecteur.";
    }

    header('Location: index.php');
    exit();
}
?>