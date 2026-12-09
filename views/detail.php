<?php $event = $data['event']; ?>
<article class="content-panel detail">
    <a class="back-link" href="./">← Terug naar de agenda</a>
    <h1><?= escape($event['title']) ?></h1>
    <dl class="event-facts">
        <div>
            <dt>Datum</dt>
            <dd><time datetime="<?= escape($event['event_date']) ?>"><?= escape(formatEventDate($event['event_date'], 'EEEE d MMMM yyyy')) ?></time></dd>
        </div>
        <div>
            <dt>Locatie</dt>
            <dd><?= escape($event['location']) ?></dd>
        </div>
    </dl>
    <h2>Over het evenement</h2>
    <p class="description"><?= escape($event['description']) ?></p>
    <?php if (($data['viewer']['role'] ?? null) === 'admin'): ?>
        <div class="detail-actions">
            <a class="button button-danger" href="?pagina=verwijderen&amp;id=<?= escape($event['id']) ?>">Evenement verwijderen</a>
        </div>
    <?php endif; ?>
</article>
