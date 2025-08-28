<?php
require_once 'db.php';

// Vérification de la connexion et du rôle
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'Directeur Général') {
    header('Location: login.php');
    exit();
}

// On récupère le paramètre "tab" de l'URL pour gérer l'affichage par défaut
$active_tab = $_GET['tab'] ?? 'demandes';

$username = $_SESSION['nom_utilisateur'];
$role = $_SESSION['role'];

// Message de succès ou d'erreur
$message = '';
if (isset($_SESSION['message_succes'])) {
    $message = '<div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">' . $_SESSION['message_succes'] . '</div>';
    unset($_SESSION['message_succes']);
} elseif (isset($_SESSION['message_erreur'])) {
    $message = '<div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400" role="alert">' . $_SESSION['message_erreur'] . '</div>';
    unset($_SESSION['message_erreur']);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Equity BCDC - Espace DG</title>
    <meta name="description" content="Tableau de bord pour Directeur Général" />
    <meta name="keywords" content="" />
    <meta name="author" content="Vincent Tshipamba" />
    <link rel="stylesheet" href="https://unpkg.com/tailwindcss@2.2.19/dist/tailwind.min.css" />
    <!--Replace with your tailwind.css once created-->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:400,700" rel="stylesheet" />
    <!-- Define your gradient here - use online tools to find a gradient matching your branding-->
    <style>
        .gradient {
            background: linear-gradient(90deg, #a12a2a 0%, #a12a2a 100%);
        }
    </style>
</head>

<body class="bg-gray-100 dark:bg-gray-900">
    <aside id="default-sidebar" class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform -translate-x-full sm:translate-x-0" aria-label="Sidebar">
        <div class="h-full px-3 py-4 overflow-y-auto bg-gray-50 dark:bg-gray-800">
            <a href="#" class="flex items-center ps-2.5 mb-5">
                <img src="./images/equity-bank-logo-removebg-preview.png" class="h-14 me-3 sm:h-20" alt="Equity BCDC Logo" />
            </a>
            <ul class="space-y-2 font-medium">
                <li>
                    <a href="dashboard_dg.php" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group bg-gray-200 dark:bg-gray-700">
                        <svg class="w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 21">
                            <path d="M16.975 11H10V4.025a1 1 0 0 0-1.066-.998 8.5 8.5 0 1 0 9.039 9.039.999.999 0 0 0-1-1.066h.002Z" />
                            <path d="M12.5 0c-.157 0-.311.01-.565.027A1 1 0 0 0 11 1.02V10h8.975a1 1 0 0 0 1-.935c.013-.188.028-.374.028-.565A8.51 8.51 0 0 0 12.5 0Z" />
                        </svg>
                        <span class="ms-3">Demandes à approuver</span>
                    </a>
                </li>
                <li>
                    <a href="dashboard_dg.php?tab=gestion_agents" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group <?php echo ($active_tab === 'gestion_agents') ? 'bg-gray-200 dark:bg-gray-700' : ''; ?>">
                        <svg class="flex-shrink-0 w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 18">
                            <path d="M14 2a3.963 3.963 0 0 0-1.4.267 6.439 6.439 0 0 1-1.331 6.638A4 4 0 1 0 14 2Zm1 9h-1.264A6.957 6.957 0 0 1 15 15v2a2.97 2.97 0 0 1-.184 1H19a1 1 0 0 0 1-1v-1a5.006 5.006 0 0 0-5-5ZM6.5 9a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9ZM8 10H5a5.006 5.006 0 0 0-5 5v2a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-2a5.006 5.006 0 0 0-5-5Z" />
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap">Gestion des agents</span>
                    </a>
                </li>
                <li>
                    <a href="logout.php" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
                        <svg class="flex-shrink-0 w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 16">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 8h11m0 0L8 4m4 4-4 4m4-11h3a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-3" />
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap">Déconnexion</span>
                    </a>
                </li>
            </ul>
        </div>
    </aside>

    <div class="p-4 sm:ml-64">
        <div class="bg-white p-6 rounded-lg shadow-lg">
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-4">Bienvenue, <?php echo htmlspecialchars($username); ?> !</h1>
            <p class="text-gray-600 dark:text-gray-400 mb-4">
                Vous êtes connecté en tant que <span class="font-semibold"><?php echo htmlspecialchars($role); ?></span>.
            </p>
            <hr class="my-6">

            <?php echo $message; ?>

            <?php if ($active_tab === 'demandes'): ?>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Demandes de recrutement à approuver</h2>

                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white dark:bg-gray-800">
                        <thead>
                            <tr>
                                <th class="py-2 px-4 border-b dark:border-gray-700 text-gray-700 dark:text-gray-300">Poste</th>
                                <th class="py-2 px-4 border-b dark:border-gray-700 text-gray-700 dark:text-gray-300">Nombre</th>
                                <th class="py-2 px-4 border-b dark:border-gray-700 text-gray-700 dark:text-gray-300">Description</th>
                                <th class="py-2 px-4 border-b dark:border-gray-700 text-gray-700 dark:text-gray-300">Statut</th>
                                <th class="py-2 px-4 border-b dark:border-gray-700 text-gray-700 dark:text-gray-300">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            try {
                                // On récupère les demandes avec le statut 'Approuvée RH'
                                $stmt = $pdo->prepare("SELECT * FROM demande_recrutement WHERE statut = 'Approuvée RH' ORDER BY date_creation DESC");
                                $stmt->execute();
                                $demandes = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                if ($demandes) {
                                    foreach ($demandes as $demande) {
                                        echo '<tr class="dark:text-gray-200">';
                                        echo '<td class="py-2 px-4 border-b dark:border-gray-700 text-center">' . htmlspecialchars($demande['poste_recherche']) . '</td>';
                                        echo '<td class="py-2 px-4 border-b dark:border-gray-700 text-center">' . htmlspecialchars($demande['nombre_personnes']) . '</td>';
                                        echo '<td class="py-2 px-4 border-b dark:border-gray-700 text-center">' . nl2br(htmlspecialchars($demande['description'])) . '</td>';
                                        echo '<td class="py-2 px-4 border-b dark:border-gray-700 text-center"><span class="py-1 px-3 rounded-full text-sm bg-blue-200 text-blue-800">' . htmlspecialchars($demande['statut']) . '</span></td>';
                                        echo '<td class="py-2 px-4 border-b dark:border-gray-700 text-center">';
                                        echo '<form action="traitement_demande_dg.php" method="POST" class="inline-block">';
                                        echo '<input type="hidden" name="id_demande" value="' . $demande['id_demande'] . '">';
                                        echo '<button type="submit" name="action" value="approuver" class="bg-green-600 hover:bg-green-700 text-white font-bold py-1 px-3 rounded-full text-sm transition-colors duration-300 mr-2">Approuver</button>';
                                        echo '<button type="submit" name="action" value="rejeter" class="bg-red-600 hover:bg-red-700 text-white font-bold py-1 px-3 rounded-full text-sm transition-colors duration-300">Rejeter</button>';
                                        echo '</form>';
                                        echo '</td>';
                                        echo '</tr>';
                                    }
                                } else {
                                    echo '<tr><td colspan="5" class="py-4 text-center text-gray-500 dark:text-gray-400">Aucune demande en attente d\'approbation.</td></tr>';
                                }
                            } catch (PDOException $e) {
                                echo '<tr><td colspan="5" class="py-4 text-center text-red-500 dark:text-red-400">Erreur lors de la récupération des demandes.</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            <?php elseif ($active_tab === 'gestion_agents'): ?>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Ajouter un nouvel agent</h2>

                <form action="traitement_agent.php" method="POST" class="space-y-4 mb-8">
                    <div class="flex items-center space-x-12 w-full">
                        <div class="w-full">
                            <label for="prenom" class="block text-gray-700 dark:text-gray-300">Prénom</label>
                            <input type="text" id="prenom" name="prenom" class="w-full mt-1 p-2 border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                        </div>
                        <div class="w-full">
                            <label for="nom" class="block text-gray-700 dark:text-gray-300">Nom</label>
                            <input type="text" id="nom" name="nom" class="w-full mt-1 p-2 border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                        </div>
                    </div>
                    <div class="flex items-center space-x-12 w-full">
                        <div class="w-full">
                            <label for="email" class="block text-gray-700 dark:text-gray-300">Email</label>
                            <input type="email" id="email" name="email" class="w-full mt-1 p-2 border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                        </div>
                        <div class="w-full">
                            <label for="telephone" class="block text-gray-700 dark:text-gray-300">Téléphone</label>
                            <input type="text" id="telephone" name="telephone" class="w-full mt-1 p-2 border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                        </div>
                    </div>
                    <div class="flex items-center space-x-12 w-full">
                        <div class="w-full">
                            <label for="username" class="block text-gray-700 dark:text-gray-300">Nom d'utilisateur</label>
                            <input type="text" id="username" name="username" class="w-full mt-1 p-2 border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                        </div>
                        <div class="w-full">
                            <label for="password" class="block text-gray-700 dark:text-gray-300">Mot de passe</label>
                            <input type="password" id="password" name="password" class="w-full mt-1 p-2 border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                        </div>
                    </div>
                    <div class="flex items-center space-x-12 w-full">
                        <div class="w-full">
                            <label for="role" class="block text-gray-700 dark:text-gray-300">Rôle</label>
                            <!-- Recuperer la liste des roles -->
                            <?php
                            $roleQuery = $pdo->prepare("SELECT * FROM role");
                            $roleQuery->execute();
                            $roles = $roleQuery->fetchAll(PDO::FETCH_ASSOC);
                            ?>
                            <select id="role" name="role" class="w-full mt-1 p-2 border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                                <option value="">Sélectionnez un rôle</option>
                                <?php foreach ($roles as $role): ?>
                                    <option value="<?php echo $role['id_role']; ?>"><?php echo htmlspecialchars($role['nom_role']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="w-full">
                            <label for="departement" class="block text-gray-700 dark:text-gray-300">Département</label>
                            <!-- Recuperer la liste des departements -->
                            <?php
                            $departementQuery = $pdo->prepare("SELECT * FROM departement");
                            $departementQuery->execute();
                            $departements = $departementQuery->fetchAll(PDO::FETCH_ASSOC);
                            ?>
                            <select id="departement" name="departement" class="w-full mt-1 p-2 border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                                <option value="">Sélectionnez un département</option>
                                <?php foreach ($departements as $departement): ?>
                                    <option value="<?php echo $departement['id_departement']; ?>"><?php echo htmlspecialchars($departement['nom_departement']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition-colors duration-300">
                        Ajouter l'agent
                    </button>
                </form>

                <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Liste des agents existants</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white dark:bg-gray-800">
                        <thead>
                            <tr>
                                <th class="py-2 px-4 border-b dark:border-gray-700 text-gray-700 dark:text-gray-300">#</th>
                                <th class="py-2 px-4 border-b dark:border-gray-700 text-gray-700 dark:text-gray-300">Prénom</th>
                                <th class="py-2 px-4 border-b dark:border-gray-700 text-gray-700 dark:text-gray-300">Nom</th>
                                <th class="py-2 px-4 border-b dark:border-gray-700 text-gray-700 dark:text-gray-300">Nom d'utilisateur</th>
                                <th class="py-2 px-4 border-b dark:border-gray-700 text-gray-700 dark:text-gray-300">Email</th>
                                <th class="py-2 px-4 border-b dark:border-gray-700 text-gray-700 dark:text-gray-300">Contact</th>
                                <th class="py-2 px-4 border-b dark:border-gray-700 text-gray-700 dark:text-gray-300">Rôle</th>
                                <th class="py-2 px-4 border-b dark:border-gray-700 text-gray-700 dark:text-gray-300">Département</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            try {
                                // On récupère la liste de tous les agents
                                $stmt = $pdo->prepare(
                                    "SELECT agent.*, role.nom_role as role, departement.nom_departement as departement
                                        FROM agent
                                        JOIN role ON agent.id_role = role.id_role
                                        JOIN departement ON agent.id_departement = departement.id_departement
                                        ORDER BY nom_utilisateur ASC"
                                );
                                $stmt->execute();
                                $agents = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                if ($agents) {
                                    foreach ($agents as $i => $agent) {
                                        echo '<tr class="dark:text-gray-200">';
                                        echo '<td class="py-2 px-4 border-b dark:border-gray-700 text-center">' . $i + 1 . '</td>';
                                        echo '<td class="py-2 px-4 border-b dark:border-gray-700 text-center">' . htmlspecialchars($agent['prenom_agent']) . '</td>';
                                        echo '<td class="py-2 px-4 border-b dark:border-gray-700 text-center">' . htmlspecialchars($agent['nom_agent']) . '</td>';
                                        echo '<td class="py-2 px-4 border-b dark:border-gray-700 text-center">' . htmlspecialchars($agent['nom_utilisateur']) . '</td>';
                                        echo '<td class="py-2 px-4 border-b dark:border-gray-700 text-center">' . htmlspecialchars($agent['email']) . '</td>';
                                        echo '<td class="py-2 px-4 border-b dark:border-gray-700 text-center">' . htmlspecialchars($agent['telephone']) . '</td>';
                                        echo '<td class="py-2 px-4 border-b dark:border-gray-700 text-center">' . htmlspecialchars($agent['role']) . '</td>';
                                        echo '<td class="py-2 px-4 border-b dark:border-gray-700 text-center">' . htmlspecialchars($agent['departement']) . '</td>';
                                        echo '</tr>';
                                    }
                                } else {
                                    echo '<tr><td colspan="3" class="py-4 text-center text-gray-500 dark:text-gray-400">Aucun agent enregistré.</td></tr>';
                                }
                            } catch (PDOException $e) {
                                echo '<tr><td colspan="3" class="py-4 text-center text-red-500 dark:text-red-400">Erreur lors de la récupération des agents.</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>