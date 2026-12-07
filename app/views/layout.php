<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gargotte Manager</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        brand: { 50: '#fff7ed', 100: '#ffedd5', 500: '#f97316', 600: '#ea580c', 900: '#7c2d12' }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 font-sans text-gray-800 antialiased h-screen flex overflow-hidden">

    <?php if(isset($_SESSION['user_id'])): ?>
    <!-- SIDEBAR -->
    <aside class="w-64 bg-white border-r border-gray-200 flex flex-col hidden md:flex">
        <div class="h-16 flex items-center px-6 border-b border-gray-100">
            <span class="text-2xl mr-2">🍽️</span>
            <span class="text-xl font-bold text-brand-600 tracking-tight">Gargotte</span>
        </div>
        
        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <?php if (in_array($_SESSION['user_role'] ?? '', ['gestionnaire', 'administrateur'])): ?>
            <a href="/admin/dashboard" class="flex items-center px-4 py-3 text-gray-600 hover:bg-brand-50 hover:text-brand-600 rounded-xl transition-colors <?= strpos($_SERVER['REQUEST_URI'], 'dashboard') !== false ? 'bg-brand-50 text-brand-600 font-medium' : '' ?>">
                <i class="fa-solid fa-chart-pie w-6"></i> Tableau de bord
            </a>
            <?php endif; ?>
            
            <a href="/admin/customers" class="flex items-center px-4 py-3 text-gray-600 hover:bg-brand-50 hover:text-brand-600 rounded-xl transition-colors <?= strpos($_SERVER['REQUEST_URI'], 'customers') !== false ? 'bg-brand-50 text-brand-600 font-medium' : '' ?>">
                <i class="fa-solid fa-users w-6"></i> Clients
            </a>
            <a href="/admin/products" class="flex items-center px-4 py-3 text-gray-600 hover:bg-brand-50 hover:text-brand-600 rounded-xl transition-colors <?= strpos($_SERVER['REQUEST_URI'], 'products') !== false ? 'bg-brand-50 text-brand-600 font-medium' : '' ?>">
                <i class="fa-solid fa-book-open w-6"></i> La Carte
            </a>
            <a href="/admin/orders" class="flex items-center px-4 py-3 text-gray-600 hover:bg-brand-50 hover:text-brand-600 rounded-xl transition-colors <?= strpos($_SERVER['REQUEST_URI'], 'orders') !== false ? 'bg-brand-50 text-brand-600 font-medium' : '' ?>">
                <i class="fa-solid fa-receipt w-6"></i> Commandes
            </a>
        </nav>

        <div class="p-4 border-t border-gray-100">
            <div class="flex items-center px-2">
                <div class="w-9 h-9 rounded-full bg-brand-100 text-brand-600 flex items-center justify-center font-bold mr-3 uppercase">
                    <?= substr($_SESSION['user_role'] ?? 'U', 0, 1) ?>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 truncate capitalize"><?= $_SESSION['user_role'] ?></p>
                    <a href="/logout" class="text-xs text-red-500 hover:text-red-700 font-medium">Déconnexion</a>
                </div>
            </div>
        </div>
    </aside>
    <?php endif; ?>

    <!-- MAIN CONTENT -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden">
        <!-- Mobile Header -->
        <?php if(isset($_SESSION['user_id'])): ?>
        <header class="md:hidden h-16 bg-white border-b border-gray-200 flex items-center justify-between px-4">
            <div class="flex items-center">
                <span class="text-2xl mr-2">🍽️</span>
                <span class="text-lg font-bold text-brand-600">Gargotte</span>
            </div>
            <a href="/logout" class="text-red-500"><i class="fa-solid fa-right-from-bracket"></i></a>
        </header>
        <?php endif; ?>

        <div class="flex-1 overflow-y-auto p-4 md:p-8">
            <div class="max-w-6xl mx-auto">
                <?= $content ?>
            </div>
        </div>
    </main>

</body>
</html>