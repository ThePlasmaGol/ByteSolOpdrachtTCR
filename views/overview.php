<section class="hero" aria-labelledby="page-title">
    <h1 id="page-title">Wat is er te doen<br class="desktop-break"> in de buurt?</h1>
    <p>Ontdek lokale evenementen en deel wat er speelt bij jou in de buurt.</p>
</section>

<?php if ($data['notice']): ?>
    <p class="notice" role="status">Je evenement staat in de agenda.</p>
<?php endif; ?>

<section class="agenda" aria-labelledby="agenda-title">
    <div class="section-title">
        <h2 id="agenda-title">Evenementen</h2>
        <span><?= count($data['events']) ?> <?= count($data['events']) === 1 ? 'evenement' : 'evenementen' ?></span>
    </div>

    <?php if ($data['events'] === []): ?>
        <div class="empty-state">
            <h3>De agenda is nog leeg</h3>
            <p>Organiseer je iets in de buurt? Voeg het eerste evenement toe.</p>
            <a class="button" href="?pagina=toevoegen">Een evenement plaatsen</a>
        </div>
    <?php else: ?>
        <div class="event-grid">
            <?php foreach ($data['events'] as $event): ?>
                <article class="event-card">
                    <time class="date-tile" datetime="<?= escape($event['event_date']) ?>">
                        <strong><?= escape(formatEventDate($event['event_date'], 'd')) ?></strong>
                        <span><?= escape(formatEventDate($event['event_date'], 'MMM yyyy')) ?></span>
                    </time>
                    <h3><a href="?pagina=evenement&amp;id=<?= escape($event['id']) ?>"><?= escape($event['title']) ?></a></h3>
                    <p class="location"><?= escape($event['location']) ?></p>
                    <p class="summary"><?= escape(mb_strimwidth($event['description'], 0, 155, '…', 'UTF-8')) ?></p>
                    <span class="card-action" aria-hidden="true">Bekijk evenement <span>↗</span></span>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
