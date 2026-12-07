<?php ob_start(); ?>
<h1>Erreur 403</h1>
<p>Vous n'avez pas les droits nécessaires pour effectuer cette action.</p>
<a href="/admin/dashboard" class="btn">Retour au tableau de bord</a>
<?php 
$content = ob_get_clean();
Flight::render('layout', ['content' => $content]); 
?>