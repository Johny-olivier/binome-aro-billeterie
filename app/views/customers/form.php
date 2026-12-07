<?php ob_start(); 
$isEdit = $client !== null;
$action = $isEdit ? "/admin/customers/update/".$client['id'] : "/admin/customers/store";
?>

<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <a href="/admin/customers" class="text-gray-500 hover:text-brand-600 text-sm flex items-center mb-4 transition-colors">
            <i class="fa-solid fa-arrow-left mr-2"></i> Retour à la liste
        </a>
        <h1 class="text-2xl font-bold text-gray-900"><?= $isEdit ? 'Modifier le client' : 'Nouveau client' ?></h1>
        <p class="text-gray-500 text-sm mt-1">Remplissez les informations ci-dessous.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
        <form method="POST" action="<?= $action ?>" class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet <span class="text-red-500">*</span></label>
                <input type="text" name="name" required value="<?= $isEdit ? htmlspecialchars($client['name']) : '' ?>" 
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand-500 outline-none transition-all">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                <input type="text" name="phone" value="<?= $isEdit ? htmlspecialchars($client['phone']) : '' ?>" 
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand-500 outline-none transition-all">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="<?= $isEdit ? htmlspecialchars($client['email']) : '' ?>" 
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand-500 outline-none transition-all">
            </div>
            
            <div class="pt-4 flex items-center justify-end space-x-3 border-t border-gray-100">
                <a href="/admin/customers" class="px-5 py-2.5 text-gray-600 font-medium hover:bg-gray-100 rounded-xl transition-colors">Annuler</a>
                <button type="submit" class="px-5 py-2.5 bg-brand-600 hover:bg-brand-500 text-white font-medium rounded-xl transition-colors shadow-lg shadow-brand-500/30">
                    <?= $isEdit ? 'Enregistrer les modifications' : 'Créer le client' ?>
                </button>
            </div>
        </form>
    </div>
</div>

<?php 
$content = ob_get_clean();
Flight::render('layout', ['content' => $content]); 
?>