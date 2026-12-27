<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/src/categorieData.php';
require_once __DIR__ . '/src/plantsData.php';
require_once __DIR__ . '/src/validation.php';

$categories = getAllCategories($pdo);

$errors = [];
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null) {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
}
if ($id === false || $id === null) {
    session_start();
    $_SESSION['message'] = 'Identifiant invalide.';
    $_SESSION['message_type'] = 'error';
    header('Location: index.php');
    exit;
}
$plant = getPlantById($pdo, $id);
if ($plant === null) {
    session_start();
    $_SESSION['message'] = 'Cette plante n\'existe pas.';
    $_SESSION['message_type'] = 'error';
    header('Location: index.php');
    exit;
}

$valeurs = [
        'nom' => $plant['nom'] ,
        'prixVente' => $plant['prix_vente'] ,
        'stock' => $plant['stock'],
        'seuilAlerte' => $plant['seuil_alerte'],
        'idCategorie' => $plant['id_categorie'] ?? '',
    ];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $valeurs = [
        'nom' => trim($_POST['nom'] ?? ''),
        'prixVente' => trim($_POST['prixVente'] ?? ''),
        'stock' => trim($_POST['stock'] ?? ''),
        'seuilAlerte' => trim($_POST['seuilAlerte'] ?? '0'),
        'idCategorie' => trim($_POST['idCategorie'] ?? ''),
    ];

    $errors = validerPlant($valeurs, $pdo);

    if (empty($errors)) {

        updatePlant(
            $pdo,
            (int) $id,
            $valeurs['nom'],
            (float) $valeurs['prixVente'],
            (int) $valeurs['stock'],
            (int) $valeurs['seuilAlerte'],
            (int) $valeurs['idCategorie']
        );

        $_SESSION['message'] = 'La plante a été ajoutée avec succès.';
        $_SESSION['message_type'] = 'success';

        header('Location: index.php');
        exit;
    }
}
require_once __DIR__ . '/includes/header.php';
?>

<!-- Add plant form -->
            <section id="add-plant"
                class="rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-900/[0.02]">

                <div class="border-b border-slate-100 p-5 sm:px-6">
                    <h2 id="head-form" class="font-['Manrope'] text-xl font-bold text-slate-900">
                        Add a new plant
                    </h2>
                    <p class="mt-1 text-sm text-slate-400">
                        Enter the plant details to add it to your inventory.
                    </p>
                </div>
                <?php if (!empty($errors)): ?>
    <div class="error-list">
        <strong>Veuillez corriger les erreurs suivantes :</strong>
        <ul>
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
 
                <form method='POST' action='modifier.php?id=<?= (int) $id?>' class="space-y-5 p-5 sm:p-6">

                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        <input type="hidden" name="id" value="<?= (int) $id ?>">
                        <!-- Plant name -->
                        <div>
                            <p class="error-message"></p>
                            <label for="plant-name" class="mb-2 block text-sm font-semibold text-slate-700">
                                Plant name <span class="text-rose-500">*</span>
                            </label>
                            <input id="plant-name" name="nom" type="text" placeholder="e.g. Monstera Deliciosa " value="<?= htmlspecialchars($valeurs['nom']) ?>"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10">
                        </div>

                        <!-- Category -->
                        <div>
                            <p class="error-message"></p>
                            <label for="plant-category" class="mb-2 block text-sm font-semibold text-slate-700">
                                Category <span class="text-rose-500">*</span>
                            </label>
                            <select id="plant-category" name="idCategorie" 
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-600 outline-none transition focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10">
                                <option value="">Select category</option>
                                <?php foreach ($categories as $ct): ?>
                                <option
                                value="<?= (int)$ct['id_categorie'] ?>"
                                <?= (string)$valeurs['idCategorie'] === (string)$ct['id_categorie'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($ct['nom'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Quantity -->
                        <div>
                            <p class="error-message"></p>
                            <label for="plant-quantity" class="mb-2 block text-sm font-semibold text-slate-700">
                                Quantity <span class="text-rose-500">*</span>
                            </label>
                            <input id="plant-quantity" name="stock" type="number" min="0" placeholder="e.g. 25" min="0"
                                value="<?= htmlspecialchars($valeurs['stock']) ?>"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10">

                        </div>

                        <!-- Price -->
                        <div>
                            <p class="error-message"></p>
                            <label for="plant-price" class="mb-2 block text-sm font-semibold text-slate-700">
                                Unit price (DH) <span class="text-rose-500">*</span>
                            </label>
                            <input id="plant-price" name="prixVente" type="number" min="0" step="0.01"
                                placeholder="e.g. 45.00" value="<?= htmlspecialchars($valeurs['prixVente']) ?>"
                                class="w-full bg-white px-4 py-3 text-sm outline-none placeholder:text-slate-400">
                            <span
                                class="flex items-center border-l border-slate-200 bg-slate-50 px-4 text-sm font-medium text-slate-500">
                                DH
                            </span>
                        </div>
                    </div>

                    <!-- Form actions -->
                    <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-100 pt-5 sm:flex-row">
                        <button type="reset"
                            class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                            Reset form
                        </button>

                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-800">
                            Save plant
                        </button>
                    </div>
                </form>
            </section>

<?php
require  __DIR__ . "/includes/footer.php";
?>                   