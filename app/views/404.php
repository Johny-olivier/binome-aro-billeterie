<?php ob_start(); ?>
<div class="error-page">
    <div class="error-emoji">🍽️</div>
    <h1 class="error-code">404</h1>
    <p class="error-title">Cette page n'est pas à la carte...</p>
    <p class="error-desc">La page que vous cherchez n'existe pas ou a été déplacée.</p>
    <a href="/admin/customers" class="btn btn-primary">Retour à l'accueil</a>
</div>
<?php 
$content = ob_get_clean();
Flight::render('layout', ['content' => $content]); 
?>