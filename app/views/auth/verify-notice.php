<div class="page-head">
    <div>
        <p class="eyebrow">Compte</p>
        <h1>Vérifiez votre e-mail</h1>
        <p class="page-subtitle">Cliquez sur le lien reçu à <?= $utilisateur ? e($utilisateur['email']) : 'votre adresse' ?> pour continuer.</p>
    </div>
</div>

<section class="panel panel--compact">
    <div class="banner banner--warning" role="status">
        <?= icon('mail', 20) ?>
        <div>
            <strong>Adresse pas encore vérifiée.</strong>
            <span>En attendant, vous pouvez consulter votre profil ou demander un nouveau lien.</span>
        </div>
        <div class="banner__actions">
            <form method="POST" action="/admin/verification-email/resend" data-loading>
                <?= csrf_field() ?>
                <button type="submit" class="btn btn--secondary btn--sm" data-loading-label="Envoi…">Renvoyer le lien</button>
            </form>
            <a class="btn btn--secondary btn--sm" href="/admin/profile">Mon profil</a>
        </div>
    </div>
</section>
