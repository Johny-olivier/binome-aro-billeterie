<?php ob_start(); ?>
<div class="min-h-[70vh] flex flex-col items-center justify-center text-center">
    <div class="text-8xl mb-6">🍽️</div>
    <h1 class="text-6xl font-bold text-gray-900 mb-2">404</h1>
    <p class="text-xl font-medium text-gray-700 mb-2">Cette page n'est pas à la carte...</p>
    <p class="text-gray-500 mb-8 max-w-md">La page que vous cherchez n'existe pas ou a été déplacée.</p>
    <a href="/admin/customers" class="px-6 py-3 bg-brand-600 hover:bg-brand-500 text-white font-medium rounded-xl transition-colors shadow-lg shadow-brand-500/30">
        Retour à l'accueil
    </a>
</div>
<?php 
$content = ob_get_clean();
Flight::render('layout', ['content' => $content]); 
?>