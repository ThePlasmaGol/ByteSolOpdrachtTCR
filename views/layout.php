<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escape($data['title']) ?> · Buurtagenda</title>
    <link rel="stylesheet" href="assets/agenda.css">
</head>
<body>
    <a class="skip" href="#inhoud">Direct naar inhoud</a>
    <header class="site-header">
        <div class="frame header-inner">
            <a class="brand" href="./">
                <span class="brand-icon" aria-hidden="true"></span>
                Buurtagenda
            </a>
            <nav aria-label="Hoofdnavigatie">
                <a class="nav-link" href="./" <?= $view === 'overview' ? 'aria-current="page"' : '' ?>>Agenda</a>
                <?php if (!empty($data['viewer'])): ?>
                    <form class="nav-form" method="post" action="?pagina=uitloggen">
                        <input type="hidden" name="csrf" value="<?= escape($data['token']) ?>">
                        <button class="nav-link" type="submit">Uitloggen</button>
                    </form>
                <?php else: ?>
                    <a class="nav-link" href="?pagina=inloggen" <?= $view === 'login' ? 'aria-current="page"' : '' ?>>Inloggen</a>
                <?php endif; ?>
                <a class="button button-small" href="?pagina=toevoegen" <?= $view === 'form' ? 'aria-current="page"' : '' ?>>
                    <span aria-hidden="true">+</span> Evenement plaatsen
                </a>
            </nav>
        </div>
    </header>
    <main id="inhoud" class="frame" tabindex="-1">
        <?php require __DIR__ . '/' . $view . '.php'; ?>
    </main>
    <footer class="site-footer">
        <div class="frame footer-inner">
            <span>Buurtagenda</span>
            <span>Een project van GreenByte Solutions</span>
        </div>
    </footer>
</body>
</html>
