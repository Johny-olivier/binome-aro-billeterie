<?php
$home = !is_logged_in() ? '/login' : (is_manager() ? '/admin/dashboard' : '/admin/orders');
?>
<div class="error-card">
    <span class="error-card__icon error-card__icon--danger"><?= icon('alert-triangle', 30) ?></span>
    <p class="eyebrow">Erreur 500</p>
    <h1>Une erreur est survenue</h1>
    <p>Le service a rencontré un problème inattendu. Aucun détail technique n’est affiché. Réessayez dans un instant.</p>
    <div class="error-card__actions">
        <a class="btn btn--primary" href="<?= e($home) ?>">Retour à l’accueil</a>
        <button type="button" class="btn btn--secondary" data-back>Page précédente</button>
    </div>
</div>
