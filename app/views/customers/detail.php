<?php ob_start(); ?>

<div style="max-width:800px;margin:0 auto">
    <div style="margin-bottom:24px">
        <a href="/admin/customers" style="color:var(--gray-500);font-size:14px;display:inline-flex;align-items:center;gap:8px">
            <?= icon('arrow-left', 16) ?> Retour à la liste
        </a>
    </div>

    <div class="page-header" style="align-items:center">
        <div class="detail-header" style="margin-bottom:0">
            <div class="detail-avatar"><?= strtoupper(substr($client['name'], 0, 1)) ?></div>
            <div>
                <h1 class="page-title" style="margin-bottom:4px"><?= htmlspecialchars($client['name']) ?></h1>
                <p style="color:var(--gray-500);font-size:14px">Fiche client</p>
            </div>
        </div>
        <a href="/admin/customers/edit/<?= $client['id'] ?>" class="btn btn-secondary"><?= icon('pencil', 16) ?> Modifier</a>
    </div>

    <div class="detail-grid">
        <div class="card">
            <div class="card-body">
                <h3 class="section-title">Coordonnées</h3>
                <div class="info-row">
                    <div class="info-icon"><?= icon('phone', 18) ?></div>
                    <div>
                        <div class="info-label">Téléphone</div>
                        <div class="info-value"><?= htmlspecialchars($client['phone'] ?? 'Non renseigné') ?></div>
                    </div>
                </div>
                <div class="info-row" style="margin-bottom:0">
                    <div class="info-icon"><?= icon('mail', 18) ?></div>
                    <div>
                        <div class="info-label">Email</div>
                        <div class="info-value"><?= htmlspecialchars($client['email'] ?? 'Non renseigné') ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body" style="text-align:center;display:flex;flex-direction:column;align-items:center;justify-content:center;height:100%">
                <div class="kpi-icon kpi-orange" style="margin-bottom:12px"><?= icon('receipt', 20) ?></div>
                <h3 class="section-title" style="margin-bottom:4px">Historique des commandes</h3>
                <p style="font-size:14px;color:var(--gray-500);margin-bottom:16px">Consultez les commandes passées par ce client.</p>
                <span style="color:var(--gray-400);font-size:13px;font-style:italic">Bientôt disponible</span>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
Flight::render('layout', ['content' => $content]); 
?>