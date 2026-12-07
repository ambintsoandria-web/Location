<a class="back-link" href="<?= e(base_url('/agent/biens')) ?>">
    ← Retour à mes biens
</a>
<section class="card confirmation-card">
    <span class="eyebrow">
        PRENDRE LE TEMPS DE CONFIRMER
    </span>
    <h1>
        Retirer ce bien du catalogue ?
    </h1>
    <p class="muted">
        Le bien sera archivé et ne sera plus proposé aux visiteurs. Les visites et l’historique de location
        seront conservés.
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
            / mois
        </p>
    </div>
    <form method="post" action="<?= e(base_url('/agent/biens/' . $bien->id . '/supprimer')) ?>" class="form-actions">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <a class="button button-light" href="<?= e(base_url('/agent/biens')) ?>">
            Conserver le bien
        </a>
        <button class="button button-danger" type="submit">
            Confirmer l’archivage
        </button>
    </form>
</section>
