



function validateContactForm() {

    // 1. Récupérer les valeurs des champs

    const nomInput = document.getElementById('nom');

    const prenomImput = document.getElementById('prenom');

    const emailInput = document.getElementById('email');



    const nomValue = nomInput.value.trim();

    const prenomValue = prenomImput.value.trim();

    const emailValue = emailInput.value.trim();



    // 2. Validation du champ "nom"

    if (nomValue === "") {

        alert("Le champ 'Nom' est obligatoire.");

        nomInput.focus(); // Met le focus sur le champ en erreur pour aider l'utilisateur

        return false; // Bloque la soumission

    }



    if (nomValue.length < 2 || nomValue.length > 100) {

        alert("Le nom doit contenir entre 2 et 100 caractères.");

        nomInput.focus();

        return false; // Bloque la soumission

    }

    if (prenomValue === "") {

        alert("Le champ 'prenom' est obligatoire.");

        prenomImput.focus(); // Met le focus sur le champ en erreur pour aider l'utilisateur

        return false; // Bloque la soumission

    }



    if (prenomValue.length < 2 || prenomValue.length > 100) {

        alert("Le prenom doit contenir entre 2 et 100 caractères.");

        prenomImput.focus();

        return false; // Bloque la soumission

    }


    // 3. Validation du champ "email"

    if (emailValue === "") {

        alert("Le champ 'Email' est obligatoire.");

        emailInput.focus();

        return false; // Bloque la soumission

    }



    // On utilise une expression régulière simple pour vérifier le format de l'email

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailRegex.test(emailValue)) {

        alert("Le format de l'adresse email est invalide.");

        emailInput.focus();

        return false; // Bloque la soumission

    }

    return true;

}