<?php ob_start(); ?>

<div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Clients</h1>
        <p class="text-gray-500 text-sm mt-1">Gérez votre base de clients (<?= count($clients) ?> au total)</p>
    </div>
    <a href="/admin/customers/create" class="inline-flex items-center justify-center px-5 py-2.5 bg-brand-600 hover:bg-brand-500 text-white font-medium rounded-xl transition-colors shadow-lg shadow-brand-500/30">
        <i class="fa-solid fa-plus mr-2"></i> Nouveau Client
    </a>
</div>

<!-- Barre de recherche -->
<form method="GET" action="/admin/customers" class="mb-6">
    <div class="relative max-w-md">
        <i class="fa-solid fa-magnifying-glass absolute left-4 top-3.5 text-gray-400"></i>
        <input type="text" name="search" placeholder="Rechercher un client par nom..." value="<?= htmlspecialchars($search) ?>" 
               class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition-all bg-white shadow-sm">
    </div>
</form>

<!-- Tableau -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                <th class="px-6 py-4 font-medium">Client</th>
                <th class="px-6 py-4 font-medium">Téléphone</th>
                <th class="px-6 py-4 font-medium">Email</th>
                <th class="px-6 py-4 font-medium text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php if (empty($clients)): ?>
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                        <i class="fa-solid fa-users-slash text-4xl text-gray-300 mb-3 block"></i>
                        Aucun client trouvé.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($clients as $c): ?>
                <tr class="hover:bg-gray-50 transition-colors group">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-brand-100 text-brand-600 flex items-center justify-center font-bold mr-3">
                                <?= strtoupper(substr($c['name'], 0, 1)) ?>
                            </div>
                            <div class="font-medium text-gray-900"><?= htmlspecialchars($c['name']) ?></div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-600"><?= htmlspecialchars($c['phone'] ?? '-') ?></td>
                    <td class="px-6 py-4 text-gray-600"><?= htmlspecialchars($c['email'] ?? '-') ?></td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="/admin/customers/<?= $c['id'] ?>" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-400 hover:text-brand-600 hover:bg-brand-50 transition-colors" title="Voir">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <a href="/admin/customers/edit/<?= $c['id'] ?>" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition-colors" title="Modifier">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <?php if (in_array($_SESSION['user_role'] ?? '', ['gestionnaire', 'administrateur'])): ?>
                        <a href="/admin/customers/delete/<?= $c['id'] ?>" onclick="return confirm('Supprimer définitivement ce client ?');" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition-colors" title="Supprimer">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php 
$content = ob_get_clean();
Flight::render('layout', ['content' => $content]); 
?>