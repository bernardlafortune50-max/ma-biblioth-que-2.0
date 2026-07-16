<?php
declare(strict_types=1);

/**
 * Insère un nouveau contact dans la base de données.
 *
 * @param PDO $pdo L'objet de connexion PDO.
 * @param array $contactData Tableau associatif contenant les données du contact.
 * @return bool True si l'insertion a réussi, false sinon.
 
 */

/**
 * Insère un nouveau contact dans la base de données.
 */
function createlecteurs(PDO $pdo, array $lecteursData): bool
{
    try {
        $stmt = $pdo->prepare("INSERT INTO lecteurs (nom, prenom, email) VALUES (:nom, :prenom, :email)");

        return $stmt->execute([
            ':nom'    => $lecteursData['nom'],
            ':prenom' => $lecteursData['prenom'],
            ':email'  => $lecteursData['email']
        ]);
    } catch (PDOException $e) {
        error_log("Erreur lors de la création : " . $e->getMessage());
        return false;
    }
}

/**
 * Récupère tous les lecteurs de la base de données.
 * * @param PDO $pdo L'objet de connexion PDO.
 * @return array La liste des lecteurs.
 */
function getAllLecteurs(PDO $pdo): array
{
    try {
        // On prépare la requête pour récupérer tous les lecteurs
        $stmt = $pdo->query("SELECT * FROM lecteurs");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Erreur lors de la récupération des lecteurs : " . $e->getMessage());
        return [];
    }
}
/**
 * Récupère un lecteur spécifique par son ID.
 */
function getLecteurById(PDO $pdo, int $id): ?array
{
    try {
        $stmt = $pdo->prepare("SELECT * FROM lecteurs WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $lecteur = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $lecteur ? $lecteur : null;
    } catch (PDOException $e) {
        error_log("Erreur lors de la récupération du lecteur : " . $e->getMessage());
        return null;
    }
}
function updateLecteurs(PDO $pdo, array $contactData): bool
{
    $sql = "UPDATE lecteurs 
            SET nom = :nom, 
                prenom = :prenom,
                email = :email, 
               WHERE id = :id";
            
    try {
        $statement = $pdo->prepare($sql);
        
        // Exécution de la requête en liant les données
        return $statement->execute($lecteursData);

    } catch (PDOException $e) {
        // En cas d'erreur, on peut la logger
        // error_log("Erreur de mise à jour : " . $e->getMessage());
        return false;
    }
}
function deleteLecteur(PDO $pdo, int $id): bool
{
    // La requête DELETE avec un marqueur pour l'ID
    $sql = "DELETE FROM lecteurs WHERE id = ?";
    
    try {
        $statement = $pdo->prepare($sql);
        
        // Exécution de la requête en liant l'ID
        return $statement->execute([$id]);

    } catch (PDOException $e) {
        // En cas d'erreur, on peut la logger
        // error_log("Erreur de suppression : " . $e->getMessage());
        return false;
    }
}
?>
