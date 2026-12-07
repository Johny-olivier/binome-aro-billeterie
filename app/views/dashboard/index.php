<?php ob_start(); ?>

<h2>Tableau de bord - Gargotte</h2>

<div style="display:flex; gap: 20px; margin-bottom: 30px;">
    <div style="flex:1; background:#ecf0f1; padding:20px; border-radius:8px; text-align:center;">
        <h3 style="margin:0; color:#7f8c8d;">Chiffre d'Affaires (Aujourd'hui)</h3>
        <p style="font-size:24px; font-weight:bold; color:#27ae60;"><?= number_format($caJour, 2) ?> €</p>
    </div>
    <div style="flex:1; background:#ecf0f1; padding:20px; border-radius:8px; text-align:center;">
        <h3 style="margin:0; color:#7f8c8d;">Commandes en cours</h3>
        <p style="font-size:24px; font-weight:bold; color:#e67e22;"><?= $commandesEnCours ?></p>
    </div>
</div>

<h3>Ventes par catégorie</h3>
<div style="width: 50%; margin: 0 auto;">
    <canvas id="salesChart"></canvas>
</div>

<!-- Inclusion de Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    const dataRaw = <?= $ventesCategories ?>;
    
    const labels = dataRaw.map(item => item.category);
    const data = dataRaw.map(item => item.total);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Ventes (€)',
                data: data,
                backgroundColor: ['#3498db', '#e74c3c', '#f1c40f']
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>

<?php 
$content = ob_get_clean();
Flight::render('layout', ['content' => $content]); 
?>