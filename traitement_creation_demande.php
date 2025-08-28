<?php

// On inclut le fichier de connexion à la base de données
require_once 'db.php';

// On vérifie si l'utilisateur est bien connecté et s'il a le rôle de Chef de Département
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // Si l'utilisateur n'a pas les permissions, on le redirige vers la page de connexion
    $_SESSION['message_erreur'] = "Vous n'êtes pas autorisé à accéder à cette page.";
    header('Location: login.php');
    exit();
}

// On vérifie que le formulaire a été soumis avec la méthode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // On s'assure que les champs requis sont remplis
    if (isset($_POST['poste']) && isset($_POST['nombre']) && isset($_POST['description'])) {

        // On récupère les données du formulaire
        $poste = htmlspecialchars($_POST['poste']);
        $nombre = intval($_POST['nombre']); // intval() assure que la valeur est bien un entier
        $description = htmlspecialchars($_POST['description']);
        $id_agent_createur = $_SESSION['user_id']; // On récupère l'ID de l'agent depuis la session

        // Le statut initial de la demande sera 'En attente RH'
        $statut = 'En attente RH';

        try {
            // On prépare la requête d'insertion. C'est essentiel pour prévenir les injections SQL.
            $sql = "INSERT INTO demande_recrutement (poste_recherche, nombre_personnes, description, statut, id_agent_createur) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);

            // On exécute la requête avec les valeurs
            $stmt->execute([$poste, $nombre, $description, $statut, $id_agent_createur]);

            // On définit un message de succès
            $_SESSION['message_succes'] = "Votre demande de recrutement a été soumise avec succès !";
        } catch (PDOException $e) {
            // En cas d'erreur de la base de données
            $_SESSION['message_erreur'] = "Erreur lors de la soumission de la demande : " . $e->getMessage();
        }
    } else {
        // Si les champs ne sont pas tous remplis
        $_SESSION['message_erreur'] = "Veuillez remplir tous les champs du formulaire.";
    }
} else {
    // Si la page est accédée directement sans formulaire POST
    $_SESSION['message_erreur'] = "Accès non autorisé.";
}

// On redirige l'utilisateur vers son tableau de bord, avec le bon onglet actif
header('Location: dashboard.php?tab=list');
exit();
