<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Gargotte</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'] }, colors: { brand: { 500: '#f97316', 600: '#ea580c' } } } } }</script>
</head>
<body class="bg-gray-50 font-sans h-screen flex">

    <!-- Côté gauche : Visuel -->
    <div class="hidden lg:flex w-1/2 bg-brand-600 text-white flex-col justify-center items-center p-12 relative overflow-hidden">
        <div class="absolute inset-0 bg-black opacity-10"></div>
        <div class="relative z-10 text-center">
            <span class="text-6xl mb-6 block">🍽️</span>
            <h1 class="text-4xl font-bold mb-4">Bienvenue à la Gargotte</h1>
            <p class="text-brand-100 text-lg">Gérez vos clients, votre carte et vos commandes en toute simplicité.</p>
        </div>
    </div>

    <!-- Côté droit : Formulaire -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
        <div class="w-full max-w-md">
            <div class="text-center mb-10 lg:text-left">
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Connexion</h2>
                <p class="text-gray-500">Entrez vos identifiants pour accéder à votre espace.</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="bg-red-50 text-red-600 p-3 rounded-lg mb-6 text-sm flex items-center">
                    <i class="fa-solid fa-circle-exclamation mr-2"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="/login" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Adresse email</label>
                    <input type="email" name="email" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition-all" placeholder="vous@exemple.fr">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
                    <input type="password" name="password" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition-all" placeholder="••••••••">
                </div>
                <button type="submit" class="w-full bg-brand-600 hover:bg-brand-500 text-white font-semibold py-3 rounded-xl transition-colors shadow-lg shadow-brand-500/30">
                    Se connecter
                </button>
            </form>

            <p class="text-center text-gray-500 text-sm mt-8">
                Pas encore de compte ? <a href="/register" class="text-brand-600 font-medium hover:underline">Créer un compte</a>
            </p>
        </div>
    </div>
</body>
</html>