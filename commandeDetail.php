<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/src/commandeData.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id <= 0) {
    $_SESSION['message'] = 'Identifiant de commande invalide.';
    $_SESSION['message_type'] = 'error';

    header('Location: commandes.php');
    exit;
}

$commande = getCommandeById($pdo, $id);

if ($commande === null) {
    $_SESSION['message'] = 'Cette commande n’existe pas.';
    $_SESSION['message_type'] = 'error';

    header('Location: commandes.php');
    exit;
}


$lignes = getLignesCommande($pdo, $id);



$statusLabels = [
    'en_attente' => 'En attente',
    'livree' => 'Livrée',
    'annulee' => 'Annulée'
];
require_once __DIR__ . '/includes/header.php';
?>

<main class="container mx-auto px-6 py-8">

    <!-- Title -->
    <div class="flex items-center justify-between mb-8">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Commande #<?= (int)$commande['id_commande'] ?>
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Date : <?= htmlspecialchars($commande['date_commande']) ?>
            </p>
        </div>

        <a href="commandes.php"
           class="rounded-lg border px-4 py-2 text-sm hover:bg-slate-100">
            ← Retour
        </a>

    </div>

    <!-- Customer information -->
    <section class="rounded-xl border bg-white p-6 mb-6">

        <h2 class="text-lg font-bold mb-4">
            Informations client
        </h2>

        <div class="grid gap-4 sm:grid-cols-2">

            <div>
                <p class="text-sm text-slate-500">Nom</p>
                <p class="font-semibold">
                    <?= htmlspecialchars($commande['clientName']) ?>
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Ville</p>
                <p class="font-semibold">
                    <?= htmlspecialchars($commande['clientVille']) ?>
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Téléphone</p>
                <p class="font-semibold">
                    <?= htmlspecialchars($commande['clientTelephone']) ?>
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Email</p>
                <p class="font-semibold">
                    <?= htmlspecialchars($commande['clientEmail']) ?>
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Statut</p>
                <p class="font-semibold">
                    <?= htmlspecialchars($statusLabels[$commande['statut']] ?? $commande['statut']) ?>
                </p>
            </div>

        </div>

    </section>

    <!-- Products -->
    <section class="rounded-xl border bg-white p-6">

        <h2 class="text-lg font-bold mb-4">
            Produits commandés
        </h2>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-slate-100">
                    <tr>
                        <th class="p-3">Produit</th>
                        <th class="p-3">Catégorie</th>
                        <th class="p-3">Prix unitaire</th>
                        <th class="p-3">Quantité</th>
                        <th class="p-3">Sous-total</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($lignes)): ?>

                        <tr>
                            <td colspan="5" class="p-5 text-center text-slate-500">
                                Aucun produit dans cette commande.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($lignes as $ligne): ?>

                            <tr class="border-t">

                                <td class="p-3 font-medium">
                                    <?= htmlspecialchars($ligne['planteName']) ?>
                                </td>

                                <td class="p-3">
                                    <?= htmlspecialchars($ligne['categorie']) ?>
                                </td>

                                <td class="p-3">
                                    <?= number_format((float)$ligne['prix_unitaire'], 2) ?> DH
                                </td>

                                <td class="p-3">
                                    <?= (int)$ligne['quantite'] ?>
                                </td>

                                <td class="p-3 font-semibold">
                                    <?= number_format((float)$ligne['sousTotal'], 2) ?> DH
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <!-- Total -->
        <div class="flex justify-end border-t mt-5 pt-5">

            <div class="text-right">
                <p class="text-sm text-slate-500">
                    Total commande
                </p>

                <p class="text-2xl font-bold text-emerald-700">
                    <?= number_format((float)$commande['totalCommande'], 2, '.', ' ') ?> DH
                </p>
            </div>

        </div>

    </section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>