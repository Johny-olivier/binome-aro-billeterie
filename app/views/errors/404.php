<?php
$home = !is_logged_in() ? '/login' : (is_manager() ? '/admin/dashboard' : '/admin/orders');
?>
<div class="error-card">
    <span class="error-card__icon"><?= icon('search', 30) ?></span>
    <p class="eyebrow">Erreur 404</p>
    <h1><?= e($titre ?? 'Page introuvable') ?></h1>
    <p><?= e($message ?? 'Cette page n’existe pas ou a été déplacée. Vérifiez l’adresse ou revenez à l’accueil.') ?></p>
    <div class="error-card__actions">
        <a class="btn btn--primary" href="<?= e($home) ?>">Retour à l’accueil</a>
        <button type="button" class="btn btn--secondary" data-back>Page précédente</button>
    </div>
</div>
