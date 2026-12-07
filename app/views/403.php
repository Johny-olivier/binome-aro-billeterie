<?php ob_start(); ?>
<div style="text-align:center; padding: 50px;">
    <h1 style="color:#e74c3c; font-size: 4em; margin-bottom: 0;">403</h1>
    <h2>Accès refusé</h2>
    <p>Désolé, vous n'avez pas les droits nécessaires pour accéder à cette page.</p>
    
    <!-- On redirige vers les clients car tous les rôles y ont accès -->
    <a href="/admin/customers" class="btn" style="margin-top: 20px;">Retour à l'accueil</a>
</div>
<?php 
$content = ob_get_clean();
Flight::render('layout', ['content' => $content]); 
?>