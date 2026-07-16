<?php
require_once 'connexion.php';

// Ajout du "s" pour correspondre à votre fichier : validate_lecteurs
function validate_lecteurs($data) {
    $errors = [];

    // Nettoyage des données
    $nom = trim($data['nom'] ?? '');
    $prenom = trim($data['prenom'] ?? '');
    $email = trim($data['email'] ?? '');

    // Validation du Nom (correction de $titre en $nom)
    if (empty($nom) || mb_strlen($nom) < 3 || mb_strlen($nom) > 120) {
        $errors['nom'] = 'Le nom doit contenir au moins 3 caractères.';
    }

    // Validation du Prénom
    if (empty($prenom) || mb_strlen($prenom) < 3) {
        $errors['prenom'] = 'Le Prénom doit contenir au moins 3 caractères.';
    }

    // Validation de l'Email
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "L'adresse email n'est pas valide.";
    }

    return $errors;
}
?>
  
