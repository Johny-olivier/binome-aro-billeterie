<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titre ?? 'BilleterieApp', ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
    <a class="lien-evitement" href="#contenu">Aller au contenu</a>

    <header>
        <p><strong>BilleterieApp</strong> — billetterie de spectacles</p>
    </header>

    <main id="contenu">
        <?= $contenu ?>
    </main>

    <footer>
        <p>ITUniversity — projet en binôme</p>
    </footer>
</body>
</html>
