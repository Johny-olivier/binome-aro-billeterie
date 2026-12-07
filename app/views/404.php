<?php ob_start(); ?>
<h1>Erreur 404</h1>
<p>La page ou l'élément demandé n'existe pas.</p>
<a href="/admin/dashboard" class="btn">Retour au tableau de bord</a>
<?php 
$content = ob_get_clean();
Flight::render('layout', ['content' => $content]); 
?>