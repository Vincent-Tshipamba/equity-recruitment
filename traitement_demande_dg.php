<?php
// On démarre la session
session_start();

// On inclut le fichier de connexion à la base de données
require_once 'db.php';

// On vérifie que l'utilisateur est bien connecté et qu'il a le rôle de Directeur Général
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'Directeur Général') {
    $_SESSION['message_erreur'] = "Vous n'êtes pas autorisé à effectuer cette action.";
    header('Location: login.php');
    exit();
}

// On vérifie que la requête a été soumise avec la méthode POST et que les champs requis sont présents
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_demande']) && isset($_POST['action'])) {

    // On récupère les données du formulaire
    $id_demande = intval($_POST['id_demande']);
    $action = htmlspecialchars($_POST['action']);

    // On détermine le nouveau statut en fonction de l'action
    if ($action === 'approuver') {
        $nouveau_statut = 'Approuvée DG';
        $message_succes = "La demande a été approuvée avec succès ! Elle peut maintenant être publiée.";
    } elseif ($action === 'rejeter') {
        $nouveau_statut = 'Rejetée';
        $message_succes = "La demande a été rejetée.";
    } else {
        // Action non reconnue
        $_SESSION['message_erreur'] = "Action non valide.";
        header('Location: dashboard_dg.php');
        exit();
    }

    try {
        // On prépare la requête de mise à jour du statut
        $sql = "UPDATE demande_recrutement SET statut = ? WHERE id_demande = ?";
        $stmt = $pdo->prepare($sql);

        // On exécute la requête
        $stmt->execute([$nouveau_statut, $id_demande]);

        // On définit le message de succès
        $_SESSION['message_succes'] = $message_succes;
    } catch (PDOException $e) {
        // En cas d'erreur de la base de données
        $_SESSION['message_erreur'] = "Erreur lors de la mise à jour de la demande : " . $e->getMessage();
    }
} else {
    // Si la page est accédée directement sans formulaire POST
    $_SESSION['message_erreur'] = "Accès non autorisé.";
}

// On redirige l'utilisateur vers son tableau de bord
header('Location: dashboard_dg.php');
exit();
