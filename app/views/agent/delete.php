<a class="back-link" href="<?= e(base_url('/agent/biens')) ?>">
    <?= e(traduire('archive.back')) ?>
</a>
<section class="card confirmation-card">
    <span class="eyebrow">
        <?= e(traduire('archive.eyebrow')) ?>
    </span>
    <h1>
        <?= e(traduire('archive.title')) ?>
    </h1>
    <p class="muted">
        <?= e(traduire('archive.copy')) ?>
    </p>
    <div class="confirmation-property">
        <span class="badge">
            <?= e($bien->reference) ?>
        </span>
        <h2>
            <?= e($bien->titre) ?>
        </h2>
        <p>
            <?= e($bien->quartier) ?>
            ·
            <?= e(money($bien->loyer_mensuel)) ?>
            <?= e(traduire('archive.month')) ?>
        </p>
    </div>
    <form method="post" action="<?= e(base_url('/agent/biens/' . $bien->id . '/supprimer')) ?>" class="form-actions">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <a class="button button-light" href="<?= e(base_url('/agent/biens')) ?>">
            <?= e(traduire('archive.keep')) ?>
        </a>
        <button class="button button-danger" type="submit">
            <?= e(traduire('archive.confirm')) ?>
        </button>
    </form>
</section>
