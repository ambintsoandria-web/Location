<a class="back-link" href="<?= e(base_url('/agent#visites')) ?>">
    ← Retour aux visites
</a>
<div class="section-heading">
    <div>
        <span class="eyebrow">
            UNE NOUVELLE LOCATION
        </span>
        <h1>
            Créer le bail
        </h1>
        <p class="muted">
            Finalisez les conditions du contrat de location.
        </p>
    </div>
    <span class="badge confirmee">
        Visite confirmée
    </span>
</div>
<div class="contract-context card">
    <div>
        <span class="eyebrow">
            LE BIEN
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
            LE LOCATAIRE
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
            LA VISITE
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
            Conditions du bail
        </h2>
        <div class="form-grid">
            <label for="date_debut">
                Date de début
                <input id="date_debut" name="date_debut" type="date"
                    value="<?= e(input('date_debut', date('Y-m-d'))) ?>" required>
            </label>
            <label
                for="jour_echeance">
                Jour d’échéance mensuelle
                <input id="jour_echeance" name="jour_echeance"
                    type="number" min="1" max="28" value="<?= e(input('jour_echeance', '5')) ?>" required>
                <small
                    class="muted">
                    Entre le 1 et le 28 de chaque mois.
                </small>
            </label>
            <label for="loyer_fixe">
                Loyer fixé
                (Ar)
                <input id="loyer_fixe" name="loyer_fixe" type="number" min="0.01" step="0.01"
                    value="<?= e(input('loyer_fixe', (string) $bien->loyer_mensuel)) ?>" required>
            </label>
            <label
                for="caution_versee">
                Caution versée (Ar)
                <input id="caution_versee" name="caution_versee" type="number"
                    min="0" step="0.01" value="<?= e(input('caution_versee', (string) $bien->caution)) ?>"
                    required>
            </label>
        </div>
        <div class="info-box">
            Le numéro de bail sera généré automatiquement. Le bien passera en « Loué » et une première
            échéance sera créée pour
            <?= e(date('m/Y')) ?>
            .
        </div>
    </section>
    <div class="form-actions">
        <a class="button button-light" href="<?= e(base_url('/agent')) ?>">
            Annuler
        </a>
        <button
            type="submit" class="button">
            Créer le contrat →
        </button>
    </div>
</form>
