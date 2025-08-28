<?php

require_once 'db.php';

if (isset($_POST['nom_utilisateur']) && isset($_POST['mot_de_passe'])) {
    $nom_utilisateur = htmlspecialchars($_POST['nom_utilisateur']);
    $mot_de_passe = htmlspecialchars($_POST['mot_de_passe']);
    $infos_incorrects = false;
    try {
        // On prépare la requête pour trouver l'agent par son nom d'utilisateur
        // L'utilisation de requêtes préparées est cruciale pour la sécurité (prévention des injections SQL)
        $query = "SELECT * FROM agent WHERE nom_utilisateur = :nom_utilisateur";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':nom_utilisateur', $nom_utilisateur);
        $stmt->execute();

        $agent = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($agent) {
            // On vérifie le mot de passe haché
            // password_verify compare le mot de passe saisi avec le mot de passe haché en BDD
            if (password_verify($mot_de_passe, $agent['mot_de_passe'])) {
                $_SESSION['logged_in'] = true;
                $_SESSION['user_id'] = $agent['id_agent'];
                $_SESSION['nom_utilisateur'] = $agent['nom_utilisateur'];

                // jOINTURE POUR RECUPERER LE ROLE
                $roleQuery = "SELECT role.nom_role FROM role JOIN agent ON role.id_role = agent.id_role WHERE agent.id_agent = :id_agent";
                $roleStmt = $pdo->prepare($roleQuery);
                $roleStmt->bindParam(':id_agent', $agent['id_agent']);
                $roleStmt->execute();
                $role = $roleStmt->fetchColumn();

                $_SESSION['role'] = $role;

                // On redirige l'utilisateur en fonction de son rôle
                switch ($_SESSION['role']) {
                    
                    case 'Directeur RH':
                        header('Location: dashboard_rh.php');
                        break;
                    case 'Directeur Général':
                        header('Location: dashboard_dg.php');
                        break;
                    case 'Community Manager':
                        header('Location: dashboard_cm.php');
                        break;
                    case 'Chef de Département':
                        header('Location: dashboard.php');
                        break;
                    default:
                        header('Location: dashboard.php');
                        break;
                }
                exit();
            } else {
                // Mot de passe incorrect
                $infos_incorrects = true;
            }
        } else {
            // Nom d'utilisateur non trouvé
            $infos_incorrects = true;
        }

        if ($infos_incorrects) {
            $_SESSION['message_erreur'] = "Nom d'utilisateur ou mot de passe incorrect.";
            header('Location: login.php');
            exit();
        }
    } catch (PDOException $th) {
        // Gestion des erreurs de base de données
        $_SESSION['message_erreur'] = "Une erreur est survenue lors de la connexion.";
        header('Location: login.php');
        exit();
    }
} else {
    // Les champs ne sont pas remplis
    $_SESSION['message_erreur'] = "Veuillez remplir tous les champs.";
    header('Location: login.php');
    exit();
}
