<?php ob_start(); ?>
<div class="error-page">
    <div class="error-emoji">🛑</div>
    <h1 class="error-code">403</h1>
    <p class="error-title">Accès refusé</p>
    <p class="error-desc">Désolé, vous n'avez pas les droits nécessaires pour accéder à cette page. Contactez un administrateur si vous pensez qu'il s'agit d'une erreur.</p>
    <a href="/admin/customers" class="btn btn-primary">Retour à l'accueil</a>
</div>
<?php 
$content = ob_get_clean();
Flight::render('layout', ['content' => $content]); 
?>