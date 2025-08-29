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
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['username']) && isset($_POST['password']) && isset($_POST['role'])) {

    // On récupère les données du formulaire
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $email = htmlspecialchars($_POST['email']);
    $telephone = htmlspecialchars($_POST['telephone']);
    $username = htmlspecialchars($_POST['username']);
    $password = $_POST['password']; // On récupère le mot de passe en clair
    $role = $_POST['role'];
    $departement = $_POST['departement'];

    // On hache le mot de passe avant de le stocker
    // PASSWORD_DEFAULT utilise l'algorithme de hachage le plus fort disponible
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        // On prépare la requête d'insertion. C'est essentiel pour prévenir les injections SQL.
        // Note: La table 'agent' ne contient pas de colonne 'id_departement', donc nous n'avons pas besoin de la spécifier.
        $sql = "INSERT INTO agent (prenom_agent, nom_agent, email, telephone, nom_utilisateur, mot_de_passe, id_role, id_departement) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);

        // On exécute la requête avec les valeurs
        $stmt->execute([$prenom, $nom, $email, $telephone, $username, $hashed_password, $role, $departement]);

        // On définit un message de succès
        $_SESSION['message_succes'] = "L'agent '" . htmlspecialchars($username) . "' a été ajouté avec succès !";
    } catch (PDOException $e) {
        // En cas d'erreur de la base de données
        $_SESSION['message_erreur'] = "Erreur lors de l'ajout de l'agent : " . $e->getMessage();
    }
} else {
    // Si la page est accédée directement sans formulaire POST
    $_SESSION['message_erreur'] = "Accès non autorisé.";
}

// On redirige l'utilisateur vers la page de gestion des agents avec l'onglet actif
header('Location: dashboard_dg.php?tab=gestion_agents');
exit();
