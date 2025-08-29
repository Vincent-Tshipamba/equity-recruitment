<?php 

$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'gestion_recrutements';

try {
    // Étape 1 : Connexion au serveur MySQL (sans spécifier la base de données)
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connexion au serveur MySQL réussie.<br>";

    // Étape 2 : Création de la base de données
    $sql_create_db = "CREATE DATABASE IF NOT EXISTS `$dbname`";
    $pdo->exec($sql_create_db);
    echo "Base de données '$dbname' créée ou déjà existante.<br>";

    // Étape 3 : Connexion à la base de données nouvellement créée
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connexion à la base de données '$dbname' réussie.<br>";

    // Étape 4 : Création des tables
    $sql_tables = "
    -- Table pour les rôles
    CREATE TABLE IF NOT EXISTS `role` (
        `id_role` INT(11) NOT NULL AUTO_INCREMENT,
        `nom_role` VARCHAR(50) NOT NULL UNIQUE,
        PRIMARY KEY (`id_role`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    -- Table pour les départements
    CREATE TABLE IF NOT EXISTS `departement` (
        `id_departement` INT(11) NOT NULL AUTO_INCREMENT,
        `nom_departement` VARCHAR(50) NOT NULL UNIQUE,
        PRIMARY KEY (`id_departement`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    -- Table Agent (utilisateur du système)
    CREATE TABLE IF NOT EXISTS `agent` (
        `id_agent` INT(11) NOT NULL AUTO_INCREMENT,
        `prenom_agent` VARCHAR(100) NOT NULL,
        `nom_agent` VARCHAR(100) NOT NULL,
        `nom_utilisateur` VARCHAR(50) NOT NULL UNIQUE,
        `email` VARCHAR(100) NOT NULL UNIQUE,
        `telephone` VARCHAR(20) NOT NULL,
        `mot_de_passe` VARCHAR(255) NOT NULL,
        `id_role` INT(11) NOT NULL,
        `id_departement` INT(11) NOT NULL,
        PRIMARY KEY (`id_agent`),
        FOREIGN KEY (`id_role`) REFERENCES `role`(`id_role`),
        FOREIGN KEY (`id_departement`) REFERENCES `departement`(`id_departement`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    -- Table Demande de recrutement
    CREATE TABLE IF NOT EXISTS `demande_recrutement` (
        `id_demande` INT(11) NOT NULL AUTO_INCREMENT,
        `poste_recherche` VARCHAR(100) NOT NULL,
        `nombre_personnes` INT(11) NOT NULL,
        `description` TEXT NOT NULL,
        `statut` VARCHAR(50) NOT NULL DEFAULT 'En attente RH',
        `date_creation` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `id_agent_createur` INT(11) NOT NULL,
        PRIMARY KEY (`id_demande`),
        FOREIGN KEY (`id_agent_createur`) REFERENCES `agent`(`id_agent`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    -- Table Annonce
    CREATE TABLE IF NOT EXISTS `annonce` (
        `id_annonce` INT(11) NOT NULL AUTO_INCREMENT,
        `id_demande` INT(11) NOT NULL,
        `titre` VARCHAR(100) NOT NULL,
        `description` TEXT NOT NULL,
        `date_publication` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `statut` VARCHAR(50) NOT NULL DEFAULT 'Active',
        PRIMARY KEY (`id_annonce`),
        FOREIGN KEY (`id_demande`) REFERENCES `demande_recrutement`(`id_demande`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    -- Table Candidat
    CREATE TABLE IF NOT EXISTS `candidat` (
        `id_candidat` INT(11) NOT NULL AUTO_INCREMENT,
        `nom_complet` VARCHAR(100) NOT NULL,
        `email` VARCHAR(100) NOT NULL,
        `telephone` VARCHAR(20) NOT NULL,
        `cv_chemin` VARCHAR(255) NOT NULL,
        `date_soumission` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id_candidat`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    
    -- Table de liaison (Recrutement)
    CREATE TABLE IF NOT EXISTS `recrutement` (
        `id_recrutement` INT(11) NOT NULL AUTO_INCREMENT,
        `id_annonce` INT(11) NOT NULL,
        `id_candidat` INT(11) NOT NULL,
        `date_candidature` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `statut` VARCHAR(50) NOT NULL DEFAULT 'En attente',
        PRIMARY KEY (`id_recrutement`),
        FOREIGN KEY (`id_annonce`) REFERENCES `annonce`(`id_annonce`),
        FOREIGN KEY (`id_candidat`) REFERENCES `candidat`(`id_candidat`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    
    -- Table Évaluation
    CREATE TABLE IF NOT EXISTS `evaluation` (
        `id_evaluation` INT(11) NOT NULL AUTO_INCREMENT,
        `id_recrutement` INT(11) NOT NULL,
        `id_agent_evaluateur` INT(11) NOT NULL,
        `note` INT(11) NOT NULL,
        `commentaire` TEXT,
        `date_evaluation` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id_evaluation`),
        FOREIGN KEY (`id_recrutement`) REFERENCES `recrutement`(`id_recrutement`),
        FOREIGN KEY (`id_agent_evaluateur`) REFERENCES `agent`(`id_agent`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";

    $pdo->exec($sql_tables);
    echo "Toutes les tables ont été créées avec succès.<br>";

    // Étape 5 : Insertion des données initiales (Rôles, Départements)
    $pdo->exec("INSERT INTO `role` (`nom_role`) VALUES 
        ('Directeur Général'),
        ('Directeur RH'),
        ('Community Manager'),
        ('Agent Évaluateur'),
        ('Agent')
        ON DUPLICATE KEY UPDATE `nom_role` = VALUES(`nom_role`)");
    echo "Rôles initiaux insérés.<br>";

    $pdo->exec("INSERT INTO `departement` (`nom_departement`) VALUES 
        ('Direction Générale'),
        ('Ressources Humaines'),
        ('Marketing & Communication'),
        ('Département IT')
        ON DUPLICATE KEY UPDATE `nom_departement` = VALUES(`nom_departement`)");
    echo "Départements initiaux insérés.<br>";

    // Étape 6 : Création du premier agent (Admin)
    // Mot de passe initial (ex: 'admin123')
    $password_agent_rh = 'admin123';
    $hashed_password = password_hash($password_agent_rh, PASSWORD_DEFAULT);

    // Récupérer l'ID du département Direction Générale
    $stmt_dept = $pdo->prepare("SELECT id_departement FROM departement WHERE nom_departement = ?");
    $stmt_dept->execute(['Direction Générale']);
    $id_dept_dg = $stmt_dept->fetchColumn();

    // Récupérer l'ID du rôle Directeur Général
    $stmt_role = $pdo->prepare("SELECT id_role FROM role WHERE nom_role = ?");
    $stmt_role->execute(['Directeur Général']);
    $id_role_dg = $stmt_role->fetchColumn();

    // On vérifie si l'agent existe déjà pour ne pas le dupliquer
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM `agent` WHERE `nom_utilisateur` = 'agentrh'");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $sql_insert_agent = "INSERT INTO `agent` (`prenom_agent`, `nom_agent`, `nom_utilisateur`, `email`, `telephone`, `mot_de_passe`, `id_role`, `id_departement`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt_agent = $pdo->prepare($sql_insert_agent);
        $stmt_agent->execute([
            'Alice', // prenom
            'Nyabokako', // nom
            'alice', // username
            'alice@mail.com', // email
            '0123456789', // telephone
            $hashed_password, // mot_de_passe
            $id_role_dg, // ID du rôle Directeur Général
            $id_dept_dg, // ID du département Général
        ]);
        echo "Le premier agent (agentdg) a été créé avec le mot de passe 'admin123'.<br>";
    } else {
        echo "L'agent 'agentdg' existe déjà. Aucune création nécessaire.<br>";
    }

    echo "<br>Initialisation de la base de données terminée avec succès !";
} catch (PDOException $e) {
    echo "Erreur lors de l'initialisation : " . $e->getMessage();
    die();
}