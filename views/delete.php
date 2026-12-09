<section class="content-panel">
    <a class="back-link" href="?pagina=evenement&amp;id=<?= escape($data['event']['id']) ?>">← Terug naar het evenement</a>
    <h1>Evenement verwijderen</h1>
    <p class="form-intro">Wil je <strong><?= escape($data['event']['title']) ?></strong> definitief uit de agenda halen?</p>
    <form class="detail-actions" method="post" action="?pagina=verwijderen&amp;id=<?= escape($data['event']['id']) ?>">
        <input type="hidden" name="csrf" value="<?= escape($data['token']) ?>">
        <button class="button button-danger" type="submit">Definitief verwijderen</button>
    </form>
</section>
