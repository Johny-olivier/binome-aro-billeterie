<?php ob_start(); ?>

<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-900">Tableau de bord</h1>
    <p class="text-gray-500 text-sm mt-1">Voici un aperçu de l'activité de votre Gargotte aujourd'hui.</p>
</div>

<!-- Cartes KPI -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 relative overflow-hidden">
        <div class="absolute right-0 top-0 w-24 h-24 bg-green-50 rounded-bl-full -mr-4 -mt-4 opacity-50"></div>
        <div class="relative">
            <div class="w-10 h-10 rounded-xl bg-green-100 text-green-600 flex items-center justify-center mb-4">
                <i class="fa-solid fa-euro-sign"></i>
            </div>
            <p class="text-sm font-medium text-gray-500 mb-1">Chiffre d'affaires (Jour)</p>
            <h3 class="text-3xl font-bold text-gray-900"><?= number_format($caJour, 2) ?> €</h3>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 relative overflow-hidden">
        <div class="absolute right-0 top-0 w-24 h-24 bg-orange-50 rounded-bl-full -mr-4 -mt-4 opacity-50"></div>
        <div class="relative">
            <div class="w-10 h-10 rounded-xl bg-orange-100 text-brand-600 flex items-center justify-center mb-4">
                <i class="fa-solid fa-clock"></i>
            </div>
            <p class="text-sm font-medium text-gray-500 mb-1">Commandes en cours</p>
            <h3 class="text-3xl font-bold text-gray-900"><?= $commandesEnCours ?></h3>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 relative overflow-hidden">
        <div class="absolute right-0 top-0 w-24 h-24 bg-blue-50 rounded-bl-full -mr-4 -mt-4 opacity-50"></div>
        <div class="relative">
            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center mb-4">
                <i class="fa-solid fa-chart-line"></i>
            </div>
            <p class="text-sm font-medium text-gray-500 mb-1">Statut du service</p>
            <h3 class="text-xl font-bold text-gray-900 mt-2">En ligne 🟢</h3>
        </div>
    </div>
</div>

<!-- Graphique -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
    <h3 class="text-lg font-bold text-gray-900 mb-6">Ventes par catégorie</h3>
    <div class="relative h-64 md:h-80 w-full">
        <canvas id="salesChart"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    const dataRaw = <?= $ventesCategories ?>;
    
    if (dataRaw.length === 0) {
        document.getElementById('salesChart').parentElement.innerHTML = '<div class="flex items-center justify-center h-full text-gray-400"><p>Aucune vente enregistrée pour le moment.</p></div>';
    } else {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: dataRaw.map(item => item.category),
                datasets: [{
                    label: 'Ventes (€)',
                    data: dataRaw.map(item => item.total),
                    backgroundColor: '#f97316',
                    borderRadius: 8,
                    barThickness: 40
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { borderDash: [4, 4], color: '#f3f4f6' }, ticks: { color: '#9ca3af' } },
                    x: { grid: { display: false }, ticks: { color: '#6b7280', font: { weight: '500' } } }
                }
            }
        });
    }
</script>

<?php 
$content = ob_get_clean();
Flight::render('layout', ['content' => $content]); 
?>