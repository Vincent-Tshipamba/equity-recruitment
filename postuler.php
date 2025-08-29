<?php
require_once 'db.php';

$annonce = null;
if (isset($_GET['id'])) {
    $id_demande = intval($_GET['id']);
    try {
        // On récupère l'annonce liée à la demande de recrutement
        // Cette requête nous permet de récupérer l'ID de l'annonce pour le formulaire
        $stmt = $pdo->prepare("SELECT id_annonce, titre FROM annonce WHERE id_demande = ?");
        $stmt->execute([$id_demande]);
        $annonce = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$annonce) {
            $_SESSION['message_erreur'] = "Offre d'emploi introuvable ou non publiée.";
            header('Location: index.php#offres');
            exit();
        }
    } catch (PDOException $e) {
        $_SESSION['message_erreur'] = "Erreur de base de données : " . $e->getMessage();
        header('Location: index.php#offres');
        exit();
    }
} else {
    $_SESSION['message_erreur'] = "ID d'offre manquant.";
    header('Location: index.php#offres');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Postuler pour un emploi</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
</head>

<body class="bg-gray-100 dark:bg-gray-900">
    <div class="flex items-center">
        <div>
            <a href="index.php">
                <img src="./images/equity.png" alt="">
            </a>
        </div>
        <div class="p-4">
            <div class="bg-white p-6 rounded-lg shadow-lg max-w-2xl mx-auto mt-12">
                <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-4">Postuler pour :<br>
                    <span class="text-blue-600"><?php echo htmlspecialchars($annonce['titre']); ?></span>
                </h1>
    
                <p class="text-gray-600 dark:text-gray-400 mb-4">
                    Veuillez remplir le formulaire ci-dessous pour soumettre votre candidature.
                </p>
    
                <?php
                // Afficher les messages de succès ou d'erreur
                if (isset($_SESSION['message_succes'])) {
                    echo '<div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">' . $_SESSION['message_succes'] . '</div>';
                    unset($_SESSION['message_succes']);
                } elseif (isset($_SESSION['message_erreur'])) {
                    echo '<div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400" role="alert">' . $_SESSION['message_erreur'] . '</div>';
                    unset($_SESSION['message_erreur']);
                }
                ?>
    
                <form action="traitement_candidature.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                    <input type="hidden" name="id_annonce" value="<?php echo htmlspecialchars($annonce['id_annonce']); ?>">
                    <input type="hidden" name="id_demande" value="<?php echo htmlspecialchars($id_demande); ?>">
    
                    <div>
                        <label for="nom" class="block text-gray-700 dark:text-gray-300 font-semibold">Nom complet</label>
                        <input type="text" id="nom" name="nom" class="w-full mt-1 p-2 border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                    </div>
                    <div>
                        <label for="email" class="block text-gray-700 dark:text-gray-300 font-semibold">Adresse e-mail</label>
                        <input type="email" id="email" name="email" class="w-full mt-1 p-2 border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                    </div>
                    <div>
                        <label for="telephone" class="block text-gray-700 dark:text-gray-300 font-semibold">Numéro de téléphone</label>
                        <input type="tel" id="telephone" name="telephone" class="w-full mt-1 p-2 border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    <div>
                        <label for="cv" class="block text-gray-700 dark:text-gray-300 font-semibold">Votre CV (PDF ou Word)</label>
                        <input type="file" id="cv" name="cv" class="w-full mt-1 p-2 border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" accept=".pdf,.doc,.docx" required>
                    </div>
    
                    <div class="flex justify-end space-x-4">
                        <button type="button" onclick="history.back()" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded transition-colors duration-300">
                            Annuler
                        </button>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition-colors duration-300">
                            Envoyer la candidature
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>