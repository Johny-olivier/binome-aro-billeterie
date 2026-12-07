<?php ob_start(); ?>
<div style="text-align:center; padding: 50px;">
    <h1 style="color:#f39c12; font-size: 4em; margin-bottom: 0;">404</h1>
    <h2>Page introuvable</h2>
    <p>La page ou l'élément que vous cherchez n'existe pas ou a été déplacé.</p>
    
    <!-- On redirige vers les clients car tous les rôles y ont accès -->
    <a href="/admin/customers" class="btn" style="margin-top: 20px;">Retour à l'accueil</a>
</div>
<?php 
$content = ob_get_clean();
Flight::render('layout', ['content' => $content]); 
?>