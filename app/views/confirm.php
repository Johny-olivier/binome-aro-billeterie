<div class="confirm-card">
    <span class="confirm-card__icon<?= !empty($danger) ? ' confirm-card__icon--danger' : '' ?>">
        <?= icon(!empty($danger) ? 'alert-triangle' : 'info', 28) ?>
    </span>
    <p class="eyebrow">Confirmation</p>
    <h1><?= e($titre ?? 'Confirmer l’action') ?></h1>
    <p><?= e($message ?? 'Vérifiez les informations avant de continuer.') ?></p>

    <form method="POST" action="<?= e($action) ?>" class="confirm-card__actions" data-loading>
        <?= csrf_field() ?>
        <a class="btn btn--secondary" href="<?= e($retour ?? '/admin/dashboard') ?>">Annuler</a>
        <button type="submit" class="btn <?= !empty($danger) ? 'btn--danger' : 'btn--primary' ?>" data-loading-label="Traitement…">
            <?= e($label_action ?? 'Confirmer') ?>
        </button>
    </form>
</div>
