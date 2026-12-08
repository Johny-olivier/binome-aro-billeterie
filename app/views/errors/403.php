<?php
$home = !is_logged_in() ? '/login' : (is_manager() ? '/admin/dashboard' : '/admin/orders');
?>
<div class="error-card">
    <span class="error-card__icon error-card__icon--danger"><?= icon('lock', 30) ?></span>
    <p class="eyebrow">Erreur 403</p>
    <h1><?= e($titre ?? 'Accès refusé') ?></h1>
    <p><?= e($message ?? 'Votre compte ne dispose pas des droits nécessaires pour effectuer cette action.') ?></p>
    <div class="error-card__actions">
        <a class="btn btn--primary" href="<?= e($home) ?>">Retour à l’accueil</a>
        <button type="button" class="btn btn--secondary" data-back>Page précédente</button>
    </div>
</div>
