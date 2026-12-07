<section class="content-panel">
    <h1><?= escape($data['title']) ?></h1>
    <?php if (isset($data['message'])): ?>
        <p><?= escape($data['message']) ?></p>
    <?php endif; ?>
    <a class="back-link" href="./">← Terug naar de agenda</a>
</section>
