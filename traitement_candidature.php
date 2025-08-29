<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nom']) && isset($_POST['email']) && isset($_POST['id_annonce']) && isset($_FILES['cv'])) {

    $nom = htmlspecialchars($_POST['nom']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $telephone = htmlspecialchars($_POST['telephone']);
    $id_annonce = intval($_POST['id_annonce']);
    $id_demande = intval($_POST['id_demande']);

    // Validation du fichier CV
    $file = $_FILES['cv'];
    $fileName = $file['name'];
    $fileTmpName = $file['tmp_name'];
    $fileSize = $file['size'];
    $fileError = $file['error'];

    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowed = ['pdf', 'doc', 'docx'];

    if (in_array($fileExt, $allowed)) {
        if ($fileError === 0) {
            if ($fileSize < 5000000) { // 5 Mo maximum
                // Créer un nom de fichier unique pour éviter les conflits
                $fileNewName = uniqid('', true) . "." . $fileExt;
                $fileDestination = 'uploads/cvs/' . $fileNewName;

                // Créer le dossier 'uploads/cvs/' s'il n'existe pas
                if (!is_dir('uploads/cvs')) {
                    mkdir('uploads/cvs', 0777, true);
                }

                // Déplacer le fichier téléchargé
                if (move_uploaded_file($fileTmpName, $fileDestination)) {
                    try {
                        // Début de la transaction
                        $pdo->beginTransaction();

                        // 1. On vérifie si le candidat existe déjà
                        $stmt = $pdo->prepare("SELECT id_candidat FROM candidat WHERE email = ?");
                        $stmt->execute([$email]);
                        $candidat = $stmt->fetch(PDO::FETCH_ASSOC);

                        $id_candidat = null;
                        if ($candidat) {
                            // Si le candidat existe, on récupère son ID
                            $id_candidat = $candidat['id_candidat'];
                        } else {
                            // Si le candidat n'existe pas, on l'insère dans la table 'candidat'
                            $sql_candidat = "INSERT INTO candidat (nom_complet, email, telephone, cv_chemin) VALUES (?, ?, ?, ?)";
                            $stmt_candidat = $pdo->prepare($sql_candidat);
                            $stmt_candidat->execute([$nom, $email, $telephone, $fileDestination]);
                            $id_candidat = $pdo->lastInsertId();
                        }

                        // 2. On insère la candidature dans la table 'recrutement'
                        $sql_recrutement = "INSERT INTO recrutement (id_annonce, id_candidat) VALUES (?, ?)";
                        $stmt_recrutement = $pdo->prepare($sql_recrutement);
                        $stmt_recrutement->execute([$id_annonce, $id_candidat]);

                        // On valide la transaction
                        $pdo->commit();

                        $_SESSION['message_succes'] = "Votre candidature a été soumise avec succès !";
                    } catch (PDOException $e) {
                        // En cas d'erreur, on annule la transaction
                        $pdo->rollBack();
                        $_SESSION['message_erreur'] = "Erreur de base de données : " . $e->getMessage();
                        // Supprimer le fichier CV si l'insertion a échoué
                        if (file_exists($fileDestination)) {
                            unlink($fileDestination);
                        }
                    }
                } else {
                    $_SESSION['message_erreur'] = "Erreur lors du téléchargement du fichier.";
                }
            } else {
                $_SESSION['message_erreur'] = "Votre fichier est trop volumineux (5 Mo max).";
            }
        } else {
            $_SESSION['message_erreur'] = "Une erreur est survenue lors du téléchargement.";
        }
    } else {
        $_SESSION['message_erreur'] = "Format de fichier non valide. Les formats acceptés sont PDF, DOC, DOCX.";
    }
} else {
    $_SESSION['message_erreur'] = "Données du formulaire manquantes.";
}

// Redirection vers la page postuler.php avec l'ID de la demande pour afficher le message
header('Location: postuler.php?id=' . $id_demande);
exit();
