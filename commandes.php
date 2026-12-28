<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/src/commandeData.php';

$commandes = getAllCommandes($pdo);

require_once __DIR__ . '/includes/header.php';

?>

<main class="container mx-auto px-6 py-8">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">
            Gestion des commandes
        </h1>
        <p class="text-sm text-slate-500 mt-1">
            Consultez et gérez toutes les commandes.
        </p>
    </div>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">

        <table class="w-full text-sm text-left">

            <thead class="bg-slate-100 text-slate-600">
                <tr>
                    <th class="p-4">N° Commande</th>
                    <th class="p-4">Date</th>
                    <th class="p-4">Client</th>
                    <th class="p-4">Ville</th>
                    <th class="p-4">Statut</th>
                    <th class="p-4">Total</th>
                    <th class="p-4">Action</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($commandes)): ?>

                    <tr>
                        <td colspan="7" class="p-6 text-center text-slate-500">
                            Aucune commande disponible.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($commandes as $commande): ?>

                        <tr class="border-t hover:bg-slate-50">

                            <td class="p-4 font-semibold">
                                #<?= (int)$commande['id_commande'] ?>
                            </td>

                            <td class="p-4">
                                <?= htmlspecialchars($commande['date_commande']) ?>
                            </td>

                            <td class="p-4">
                                <?= htmlspecialchars($commande['clientName']) ?>
                            </td>

                            <td class="p-4">
                                <?= htmlspecialchars($commande['clientVille']) ?>
                            </td>

                            <td class="p-4">
                                <?php
                                $statusLabels = [
                                    'en_attente' => 'En attente',
                                    'livree' => 'Livrée',
                                    'annulee' => 'Annulée'
                                ];
                                ?>
                                <?= htmlspecialchars($statusLabels[$commande['statut']] ?? $commande['statut']) ?>
                            </td>

                            <td class="p-4 font-semibold">
                                <?= number_format((float)$commande['totalCommande'], 2, '.', ' ') ?>
                                DH
                            </td>

                            <td class="p-4">
                                <a
                                    href="commandeDetail.php?id=<?= (int)$commande['id_commande'] ?>"
                                    class="text-blue-600 font-semibold hover:underline">
                                    Détail →
                                </a>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>