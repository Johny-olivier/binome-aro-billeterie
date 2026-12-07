<?php ob_start(); 

// Décodage des données JSON passées par le contrôleur
$data = json_decode($ventesCategories, true) ?: [];
$max = 0;
foreach ($data as $item) { if ($item['total'] > $max) $max = $item['total']; }
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Tableau de bord</h1>
        <p class="page-subtitle" style="margin-bottom:0">Voici un aperçu de l'activité de votre Gargotte aujourd'hui.</p>
    </div>
</div>

<!-- KPI -->
<div class="kpi-grid">
    <div class="kpi-card kpi-green">
        <div class="kpi-blob"></div>
        <div class="kpi-icon"><?= icon('euro', 20) ?></div>
        <div class="kpi-label">Chiffre d'affaires (Jour)</div>
        <div class="kpi-value"><?= number_format($caJour, 2) ?> €</div>
    </div>
    <div class="kpi-card kpi-orange">
        <div class="kpi-blob"></div>
        <div class="kpi-icon"><?= icon('clock', 20) ?></div>
        <div class="kpi-label">Commandes en cours</div>
        <div class="kpi-value"><?= $commandesEnCours ?></div>
    </div>
    <div class="kpi-card kpi-blue">
        <div class="kpi-blob"></div>
        <div class="kpi-icon"><?= icon('chart-line', 20) ?></div>
        <div class="kpi-label">Statut du service</div>
        <div class="kpi-value" style="font-size:20px">En ligne 🟢</div>
    </div>
</div>

<!-- Graphique CSS PUR -->
<div class="chart-card">
    <h3 class="section-title">Ventes par catégorie</h3>
    <?php if (empty($data)): ?>
        <div class="empty-chart">
            <p>Aucune vente enregistrée pour le moment.</p>
        </div>
    <?php else: ?>
        <div class="chart">
            <?php foreach ($data as $item): 
                $h = $max > 0 ? round(($item['total'] / $max) * 100) : 0;
            ?>
            <div class="chart-col">
                <div class="chart-bar" style="height:<?= $h ?>%" title="<?= htmlspecialchars($item['category']) ?> : <?= number_format($item['total'], 2) ?> €">
                    <span class="chart-value"><?= number_format($item['total'], 2) ?> €</span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="chart-labels">
            <?php foreach ($data as $item): ?>
                <div class="chart-label"><?= htmlspecialchars($item['category']) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php 
$content = ob_get_clean();
Flight::render('layout', ['content' => $content]); 
?>