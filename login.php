<?php session_start();
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    // Si l'utilisateur est déjà connecté, on le redirige selon son role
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
}   
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Equity BCDC - Recrutement</title>
    <meta name="description" content="Site de présentation de l'Equity BCDC" />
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

<body>
    <section class="bg-gray-50 dark:bg-gray-900">
        <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto md:h-screen lg:py-0">
            <a href="index.php" class="flex items-center text-2xl font-semibold text-gray-900 dark:text-white">
                <img class="w-48 h-34 mr-2" src="./images/equity-bank-logo-removebg-preview.png" alt="logo">
            </a>
            <div class="w-full bg-white rounded-lg shadow dark:border md:mt-0 sm:max-w-md xl:p-0 dark:bg-gray-800 dark:border-gray-700">
                <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                    <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl dark:text-white">
                        Connexion - Espace Agent
                    </h1>
                    <form class="space-y-4 md:space-y-6" action="auth.php" method="POST">
                        <div>
                            <label for="nom_utilisateur" class="block mb-2 text-sm font-medium text-gray-900">Nom d'utilisateur</label>
                            <input type="text" name="nom_utilisateur" id="nom_utilisateur" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="Votre nom d'utilisateur" required>
                        </div>
                        <div>
                            <label for="mot_de_passe" class="block mb-2 text-sm font-medium text-gray-900">Mot de passe</label>
                            <input type="password" name="mot_de_passe" id="mot_de_passe" placeholder="••••••••" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input id="remember" aria-describedby="remember" type="checkbox" class="w-4 h-4 border border-gray-300 rounded bg-gray-50 focus:ring-3 focus:ring-primary-300 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-primary-600 dark:ring-offset-gray-800">
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="remember" class="text-gray-500 dark:text-gray-300">Remember me</label>
                                </div>
                            </div>
                        </div>
                        <?php if (isset($_SESSION['message_erreur'])): ?>
                            <div class="text-red-500 text-sm">
                                <?php echo $_SESSION['message_erreur']; unset($_SESSION['message_erreur']); ?>
                            </div>
                        <?php endif; ?>
                        <button type="submit" class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center transition-colors duration-300">
                            Se connecter
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</body>

</html>