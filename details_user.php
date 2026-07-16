<main style="max-width: 600px; margin: 30px auto; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); font-family: Arial, sans-serif;">
    <h2 style="color: #2c3e50; border-bottom: 2px solid #2ecc71; padding-bottom: 10px;">Fiche de Informations</h2>
    
    <div style="margin: 20px 0; line-height: 1.8;">
        <p><strong>Identifiant unique (ID) :</strong> #<?php echo htmlspecialchars((string)$lecteur['id']); ?></p>
        <p><strong>Nom de famille :</strong> <?php echo htmlspecialchars($lecteur['nom']); ?></p>
        <p><strong>Prénom :</strong> <?php echo htmlspecialchars($lecteur['prenom']); ?></p>
        <p><strong>Adresse Email :</strong> <?php echo htmlspecialchars($lecteur['email']); ?></p>
    </div>

    <div style="margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px;">
        <a href="index.php?action=list" style="
            display: inline-block;
            background-color: #7f8c8d;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        ">Retour à la liste</a>
    </div>
</main>