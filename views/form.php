<section class="content-panel">
    <a class="back-link" href="./">← Terug naar de agenda</a>
    <h1>Evenement plaatsen</h1>
    <p class="form-intro">Alle velden zijn verplicht. Gebruik een openbare locatie en laat privégegevens weg.</p>

    <?php if ($data['errors'] || $data['formError']): ?>
        <div class="form-error" role="alert">
            <?php if ($data['formError']): ?>
                <p><?= escape($data['formError']) ?></p>
            <?php else: ?>
                <p>Controleer de volgende velden:</p>
                <ul>
                    <?php foreach ($data['errors'] as $field => $error): ?>
                        <li><a href="#<?= escape($field) ?>"><?= escape(EventForm::FIELDS[$field]['label']) ?></a> <?= escape($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <form class="event-form" method="post" action="?pagina=toevoegen">
        <input type="hidden" name="csrf" value="<?= escape($data['token']) ?>">
        <?php foreach (EventForm::FIELDS as $field => $rules): ?>
            <?php
            $id = escape($field);
            $value = escape($data['values'][$field]);
            $error = $data['errors'][$field] ?? null;
            $errorAttributes = $error ? ' aria-invalid="true" aria-describedby="' . $id . '-error"' : '';
            $fieldClass = in_array($field, ['event_date', 'location'], true) ? 'field field-half' : 'field';
            ?>
            <div class="<?= $fieldClass ?>">
                <label for="<?= $id ?>"><?= escape($rules['label']) ?></label>
                <?php if ($field === 'description'): ?>
                    <textarea id="<?= $id ?>" name="<?= $id ?>" rows="5" maxlength="<?= $rules['limit'] ?>" required<?= $errorAttributes ?>><?= $value ?></textarea>
                <?php elseif ($field === 'event_date'): ?>
                    <input type="date" id="<?= $id ?>" name="<?= $id ?>" value="<?= $value ?>" min="0001-01-01" max="9999-12-31" required<?= $errorAttributes ?>>
                <?php else: ?>
                    <input type="text" id="<?= $id ?>" name="<?= $id ?>" value="<?= $value ?>" maxlength="<?= $rules['limit'] ?>" required<?= $errorAttributes ?>>
                <?php endif; ?>
                <?php if ($error): ?>
                    <p class="field-error" id="<?= $id ?>-error"><?= escape($error) ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        <button class="button" type="submit">Publiceer evenement</button>
    </form>
</section>
