<section class="content-panel">
    <a class="back-link" href="./">← Terug naar de agenda</a>
    <h1>Inloggen</h1>
    <?php if ($data['publishing']): ?>
        <p class="form-intro">Log in om een evenement in de buurtagenda te plaatsen.</p>
    <?php endif; ?>
    <?php if ($data['error'] !== null): ?>
        <p class="form-error" role="alert"><?= escape($data['error']) ?></p>
    <?php endif; ?>
    <form class="event-form" method="post" action="?pagina=inloggen<?= $data['publishing'] ? '&amp;vervolg=plaatsen' : '' ?>">
        <input type="hidden" name="csrf" value="<?= escape($data['token']) ?>">
        <div class="field">
            <label for="username">Gebruikersnaam</label>
            <input id="username" name="username" autocomplete="username" value="<?= escape($data['username']) ?>" required>
        </div>
        <div class="field">
            <label for="password">Wachtwoord</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
        </div>
        <button class="button" type="submit">Inloggen</button>
    </form>
</section>
