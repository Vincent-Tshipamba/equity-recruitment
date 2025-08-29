<?php
require_once 'db.php';

// Vérification de la connexion et du rôle
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'Community Manager') {
    $_SESSION['message_erreur'] = "Vous n'êtes pas autorisé à effectuer cette action.";
    header('Location: login.php');
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_demande']) && isset($_POST['action'])) {

    $id_demande = intval($_POST['id_demande']);
    $action = htmlspecialchars($_POST['action']);

    if ($action === 'publier') {
        $nouveau_statut = 'Publiée';
        $message_succes = "L'annonce a été publiée avec succès !";
    } else {
        $_SESSION['message_erreur'] = "Action non valide.";
        header('Location: dashboard_cm.php');
        exit();
    }

    try {
        $sql = "UPDATE demande_recrutement SET statut = ? WHERE id_demande = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nouveau_statut, $id_demande]);

        $_SESSION['message_succes'] = $message_succes;
    } catch (PDOException $e) {
        $_SESSION['message_erreur'] = "Erreur lors de la publication de l'annonce : " . $e->getMessage();
    }
} else {
    $_SESSION['message_erreur'] = "Accès non autorisé.";
}

header('Location: dashboard_cm.php');
exit();
