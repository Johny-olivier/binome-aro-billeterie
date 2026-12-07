<?php ob_start(); ?>

<div class="max-w-3xl mx-auto">
    <div class="mb-8">
        <a href="/admin/customers" class="text-gray-500 hover:text-brand-600 text-sm flex items-center mb-4 transition-colors">
            <i class="fa-solid fa-arrow-left mr-2"></i> Retour à la liste
        </a>
        <div class="flex items-start justify-between">
            <div class="flex items-center">
                <div class="w-16 h-16 rounded-full bg-brand-100 text-brand-600 flex items-center justify-center text-2xl font-bold mr-5">
                    <?= strtoupper(substr($client['name'], 0, 1)) ?>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900"><?= htmlspecialchars($client['name']) ?></h1>
                    <p class="text-gray-500 text-sm mt-1">Client depuis le <?= date('d/m/Y', strtotime($client['created_at'] ?? 'now')) ?></p>
                </div>
            </div>
            <a href="/admin/customers/edit/<?= $client['id'] ?>" class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 text-gray-700 font-medium rounded-xl hover:bg-gray-50 transition-colors shadow-sm">
                <i class="fa-solid fa-pen mr-2 text-gray-400"></i> Modifier
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-4">Coordonnées</h3>
            <div class="space-y-4">
                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-lg bg-gray-50 text-gray-400 flex items-center justify-center mr-3"><i class="fa-solid fa-phone"></i></div>
                    <div>
                        <p class="text-xs text-gray-500">Téléphone</p>
                        <p class="font-medium text-gray-900"><?= htmlspecialchars($client['phone'] ?? 'Non renseigné') ?></p>
                    </div>
                </div>
                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-lg bg-gray-50 text-gray-400 flex items-center justify-center mr-3"><i class="fa-solid fa-envelope"></i></div>
                    <div>
                        <p class="text-xs text-gray-500">Email</p>
                        <p class="font-medium text-gray-900"><?= htmlspecialchars($client['email'] ?? 'Non renseigné') ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-center items-center text-center">
            <div class="w-12 h-12 rounded-full bg-brand-50 text-brand-500 flex items-center justify-center text-xl mb-3">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <h3 class="font-semibold text-gray-900">Historique des commandes</h3>
            <p class="text-sm text-gray-500 mt-1 mb-4">Consultez les commandes passées par ce client.</p>
            <!-- Lien vers la partie du binôme -->
            <button class="text-brand-600 font-medium text-sm hover:underline" disabled>Bientôt disponible</button>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
Flight::render('layout', ['content' => $content]); 
?>