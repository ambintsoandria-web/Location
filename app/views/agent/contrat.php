<a class="back-link" href="<?= e(base_url('/agent/visites')) ?>">
    <?= e(traduire('lease.back')) ?>
</a>
<div class="section-heading">
    <div>
        <span class="eyebrow">
            <?= e(traduire('lease.eyebrow')) ?>
        </span>
        <h1>
            <?= e(traduire('lease.title')) ?>
        </h1>
        <p class="muted">
            <?= e(traduire('lease.copy')) ?>
        </p>
    </div>
    <span class="badge confirmee">
        <?= e(traduire('lease.visit_confirmed')) ?>
    </span>
</div>
<div class="contract-context card">
    <div>
        <span class="eyebrow">
            <?= e(traduire('lease.property')) ?>
        </span>
        <h3>
            <?= e($bien->titre) ?>
        </h3>
        <p class="muted">
            <?= e($bien->quartier) ?>
            ·
            <?= e($bien->reference) ?>
        </p>
    </div>
    <div>
        <span class="eyebrow">
            <?= e(traduire('lease.tenant')) ?>
        </span>
        <h3>
            <?= e($client->prenom . ' ' . $client->nom) ?>
        </h3>
        <p class="muted">
            <?= e($client->email) ?>
        </p>
    </div>
    <div>
        <span class="eyebrow">
            <?= e(traduire('lease.visit')) ?>
        </span>
        <h3>
            <?= e(display_date($visite->date_visite, true)) ?>
        </h3>
    </div>
</div>
<?php if ($error !== ''): ?>
    <div class="alert alert-error" role="alert">
        <?= e($error) ?>
    </div>
<?php endif; ?>
<form method="post" action="<?= e(base_url('/agent/visites/' . $visite->id . '/contrat')) ?>" class="form-page">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <section class="card form-section">
        <h2>
            <?= e(traduire('lease.terms')) ?>
        </h2>
        <div class="form-grid">
            <label for="date_debut">
                <?= e(traduire('lease.start_date')) ?>
                <input id="date_debut" name="date_debut" type="date"
                    value="<?= e(input('date_debut', date('Y-m-d'))) ?>" required>
            </label>
            <label
                for="jour_echeance">
                <?= e(traduire('lease.due_day')) ?>
                <input id="jour_echeance" name="jour_echeance"
                    type="number" min="1" max="28" value="<?= e(input('jour_echeance', '5')) ?>" required>
                <small
                    class="muted">
                    <?= e(traduire('lease.due_day_range')) ?>
                </small>
            </label>
            <label for="loyer_fixe">
                <?= e(traduire('lease.fixed_rent')) ?>
                <input id="loyer_fixe" name="loyer_fixe" type="number" min="0.01" step="0.01"
                    value="<?= e(input('loyer_fixe', (string) $bien->loyer_mensuel)) ?>" required>
            </label>
            <label
                for="caution_versee">
                <?= e(traduire('lease.deposit_paid')) ?>
                <input id="caution_versee" name="caution_versee" type="number"
                    min="0" step="0.01" value="<?= e(input('caution_versee', (string) $bien->caution)) ?>"
                    required>
            </label>
        </div>
        <div class="info-box">
            <?= e(traduire('lease.auto_created', ['month' => date('m/Y')])) ?>
        </div>
    </section>
    <div class="form-actions">
        <a class="button button-light" href="<?= e(base_url('/agent')) ?>">
            <?= e(traduire('common.cancel')) ?>
        </a>
        <button
            type="submit" class="button">
            <?= e(traduire('lease.create_contract')) ?>
        </button>
    </div>
</form>
