<?php
require_once 'db.php';

// Vérification de la connexion et du rôle
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'Community Manager') {
    header('Location: login.php');
    exit();
}

$demande = null;
if (isset($_GET['id'])) {
    $id_demande = intval($_GET['id']);
    try {
        $stmt = $pdo->prepare("SELECT poste_recherche, description FROM demande_recrutement WHERE id_demande = ? AND statut = 'Approuvée DG'");
        $stmt->execute([$id_demande]);
        $demande = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$demande) {
            $_SESSION['message_erreur'] = "Demande introuvable ou déjà publiée.";
            header('Location: dashboard_cm.php');
            exit();
        }
    } catch (PDOException $e) {
        $_SESSION['message_erreur'] = "Erreur de base de données : " . $e->getMessage();
        header('Location: dashboard_cm.php');
        exit();
    }
} else {
    $_SESSION['message_erreur'] = "ID de demande manquant.";
    header('Location: dashboard_cm.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publier une annonce</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
</head>

<body class="bg-gray-100 dark:bg-gray-900">
    <aside id="default-sidebar" class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform -translate-x-full sm:translate-x-0" aria-label="Sidebar">
        <div class="h-full px-3 py-4 overflow-y-auto bg-gray-50 dark:bg-gray-800">
            <a href="index.php" class="flex items-center ps-2.5 mb-5">
                <img src="./images/equity-bank-logo-removebg-preview.png" class="h-14 me-3 sm:h-20" alt="Equity BCDC Logo" />
            </a>
            <ul class="space-y-2 font-medium">
                <li>
                    <a href="dashboard_cm.php" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
                        <svg class="w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 21">
                            <path d="M16.975 11H10V4.025a1 1 0 0 0-1.066-.998 8.5 8.5 0 1 0 9.039 9.039.999.999 0 0 0-1-1.066h.002Z" />
                            <path d="M12.5 0c-.157 0-.311.01-.565.027A1 1 0 0 0 11 1.02V10h8.975a1 1 0 0 0 1-.935c.013-.188.028-.374.028-.565A8.51 8.51 0 0 0 12.5 0Z" />
                        </svg>
                        <span class="ms-3">Annonces à publier</span>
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
        <div class="bg-white p-6 rounded-lg shadow-lg max-w-2xl mx-auto mt-12">
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-4">Publier l'annonce</h1>
            <p class="text-gray-600 dark:text-gray-400 mb-4">
                Rédigez le contenu public pour la demande de poste : **<?php echo htmlspecialchars($demande['poste_recherche']); ?>**
            </p>

            <form action="traitement_publication.php" method="POST" class="space-y-4">
                <input type="hidden" name="id_demande" value="<?php echo htmlspecialchars($id_demande); ?>">

                <div>
                    <label for="titre" class="block text-gray-700 dark:text-gray-300 font-semibold">Titre de l'annonce</label>
                    <input type="text" id="titre" name="titre" class="w-full mt-1 p-2 border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" value="<?php echo htmlspecialchars($demande['poste_recherche']); ?>" required>
                </div>
                <div>
                    <label for="contenu" class="block text-gray-700 dark:text-gray-300 font-semibold">Contenu de l'annonce</label>
                    <textarea id="contenu" name="contenu" rows="8" class="w-full mt-1 p-2 border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" required><?php echo $demande['description']; ?></textarea>
                </div>

                <div class="flex justify-end space-x-4">
                    <button type="button" onclick="history.back()" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded transition-colors duration-300">
                        Annuler
                    </button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition-colors duration-300">
                        Publier
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>