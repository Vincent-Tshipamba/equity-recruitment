<?php
// On démarre la session
session_start();

// On inclut le fichier de connexion à la base de données
require_once 'db.php';

// On vérifie que l'utilisateur est bien connecté et qu'il a le rôle de Community Manager
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    $_SESSION['message_erreur'] = "Vous n'êtes pas autorisé à effectuer cette action.";
    header('Location: login.php');
    exit();
}

// On vérifie que la requête a été soumise avec la méthode POST et que les champs requis sont présents
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_demande']) && isset($_POST['titre']) && isset($_POST['contenu'])) {

    // On récupère les données du formulaire
    $id_demande = intval($_POST['id_demande']);
    $titre_annonce = htmlspecialchars($_POST['titre']);
    $contenu_annonce = htmlspecialchars($_POST['contenu']);

    try {
        // Début de la transaction pour garantir que les deux requêtes s'exécutent correctement
        $pdo->beginTransaction();

        // 1. Insertion de l'annonce dans la table 'annonce'
        $sql_insert_annonce = "INSERT INTO annonce (id_demande, titre, description, statut, date_publication) VALUES (?, ?, ?, 'Publié', NOW())";
        $stmt_insert = $pdo->prepare($sql_insert_annonce);
        $stmt_insert->execute([$id_demande, $titre_annonce, $contenu_annonce]);

        // 2. Mise à jour du statut de la demande dans la table 'demande_recrutement'
        $sql_update_demande = "UPDATE demande_recrutement SET statut = 'Annonce publiée' WHERE id_demande = ?";
        $stmt_update = $pdo->prepare($sql_update_demande);
        $stmt_update->execute([$id_demande]);

        // On valide la transaction
        $pdo->commit();

        $_SESSION['message_succes'] = "L'annonce a été publiée avec succès !";
    } catch (PDOException $e) {
        // En cas d'erreur, on annule la transaction
        $pdo->rollBack();
        $_SESSION['message_erreur'] = "Erreur lors de la publication de l'annonce : " . $e->getMessage();
    }
} else {
    // Si la page est accédée directement sans formulaire POST
    $_SESSION['message_erreur'] = "Accès non autorisé.";
}

// On redirige l'utilisateur vers son tableau de bord
header('Location: dashboard_cm.php');
exit();
