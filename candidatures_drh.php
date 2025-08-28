<?php
require_once 'db.php';

try {
    // Requête pour récupérer toutes les candidatures avec les informations de l'annonce et du candidat
    $stmt = $pdo->prepare("
        SELECT
            candidat.nom_complet,
            candidat.email,
            candidat.telephone,
            candidat.cv_chemin,
            recrutement.date_candidature,
            recrutement.statut,
            annonce.titre
        FROM
            recrutement
        JOIN
            candidat ON recrutement.id_candidat = candidat.id_candidat
        JOIN
            annonce ON recrutement.id_annonce = annonce.id_annonce
        ORDER BY
            recrutement.date_candidature DESC
    ");
    $stmt->execute();
    $candidatures = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($candidatures) {
        echo '<table class="min-w-full bg-white dark:bg-gray-800">';
        echo '<thead>';
        echo '<tr>';
        echo '<th class="py-2 px-4 border-b dark:border-gray-700 text-gray-700 dark:text-gray-300">Offre</th>';
        echo '<th class="py-2 px-4 border-b dark:border-gray-700 text-gray-700 dark:text-gray-300">Nom du candidat</th>';
        echo '<th class="py-2 px-4 border-b dark:border-gray-700 text-gray-700 dark:text-gray-300">Email</th>';
        echo '<th class="py-2 px-4 border-b dark:border-gray-700 text-gray-700 dark:text-gray-300">Téléphone</th>';
        echo '<th class="py-2 px-4 border-b dark:border-gray-700 text-gray-700 dark:text-gray-300">Date</th>';
        echo '<th class="py-2 px-4 border-b dark:border-gray-700 text-gray-700 dark:text-gray-300">CV</th>';
        echo '</tr>';
        echo '</thead>';
        echo '<tbody>';

        foreach ($candidatures as $candidature) {
            echo '<tr class="dark:text-gray-200">';
            echo '<td class="py-2 px-4 border-b dark:border-gray-700">' . htmlspecialchars($candidature['titre']) . '</td>';
            echo '<td class="py-2 px-4 border-b dark:border-gray-700">' . htmlspecialchars($candidature['nom_complet']) . '</td>';
            echo '<td class="py-2 px-4 border-b dark:border-gray-700">' . htmlspecialchars($candidature['email']) . '</td>';
            echo '<td class="py-2 px-4 border-b dark:border-gray-700">' . htmlspecialchars($candidature['telephone']) . '</td>';
            echo '<td class="py-2 px-4 border-b dark:border-gray-700">' . date('d/m/Y H:i', strtotime($candidature['date_candidature'])) . '</td>';
            echo '<td class="py-2 px-4 border-b dark:border-gray-700"><a href="' . htmlspecialchars($candidature['cv_chemin']) . '" target="_blank" class="text-blue-500 hover:underline">Télécharger CV</a></td>';
            echo '</tr>';
        }

        echo '</tbody>';
        echo '</table>';
    } else {
        echo '<p class="text-gray-500 dark:text-gray-400">Aucune candidature n\'a été soumise pour le moment.</p>';
    }
} catch (PDOException $e) {
    echo '<p class="text-red-500 dark:text-red-400">Erreur lors de la récupération des candidatures : ' . $e->getMessage() . '</p>';
}
