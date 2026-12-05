<a class="back-link" href="<?= e(base_url('/agent')) ?>">
    ← Retour au tableau de bord
</a>
<div class="section-heading">
    <div>
        <span class="eyebrow">
            VOTRE PORTEFEUILLE
        </span>
        <h1>
            Ajouter un bien
        </h1>
        <p class="muted">
            Les bonnes informations font les bonnes rencontres.
        </p>
    </div>
    <span class="badge disponible">
        Publication immédiate
    </span>
</div>
<?php if ($error !== ''): ?>
    <div class="alert alert-error" role="alert">
        <?= e($error) ?>
    </div>
<?php endif; ?>
<form method="post" action="<?= e(base_url('/agent/biens')) ?>" class="form-page">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <section class="card form-section">
        <div class="form-section-title">
            <span class="step-number">
                01
            </span>
            <div>
                <h2>
                    Le bien en quelques mots
                </h2>
                <p class="muted">
                    Présentez ce qui le rend unique.
                </p>
            </div>
        </div>
        <div class="form-grid">
            <label class="full-width" for="titre">
                Titre de l’annonce
                <input id="titre" name="titre"
                    value="<?= e(input('titre')) ?>" required
                    placeholder="Un appartement lumineux au cœur du quartier">
            </label>
            <label for="type_bien">
                Type de
                bien
                <select id="type_bien" name="type_bien"
                    required>
                    <?php foreach ($types as $typeBien): ?>
                        <option value="<?= e($typeBien->code) ?>" <?= input('type_bien') === $typeBien->code ? 'selected' : '' ?>>
                            <?= e($typeBien->libelle) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label for="quartier">
                Quartier
                <input id="quartier" name="quartier"
                    value="<?= e(input('quartier')) ?>" required>
            </label>
            <label class="full-width" for="adresse">
                Adresse
                complète
                <input id="adresse" name="adresse" value="<?= e(input('adresse')) ?>" required>
            </label>
            <label
                class="full-width" for="description">
                Description
                <textarea id="description" name="description" rows="5"
                    placeholder="Disposition, luminosité, équipements, proximité…"><?= e(input('description')) ?></textarea>
            </label>
        </div>
    </section>
    <section class="card form-section">
        <div class="form-section-title">
            <span class="step-number">
                02
            </span>
            <div>
                <h2>
                    Caractéristiques et loyer
                </h2>
                <p class="muted">
                    Les détails pratiques pour vos futurs locataires.
                </p>
            </div>
        </div>
        <div class="form-grid">
            <label for="surface_m2">
                Surface (m²)
                <input id="surface_m2" name="surface_m2"
                    type="number" min="0.01" step="0.01" value="<?= e(input('surface_m2')) ?>" required>
            </label>
            <label
                for="nb_pieces">
                Nombre de pièces
                <input id="nb_pieces" name="nb_pieces" type="number" min="1" step="1"
                    value="<?= e(input('nb_pieces', '1')) ?>" required>
            </label>
            <label for="loyer_mensuel">
                Loyer mensuel
                (Ar)
                <input id="loyer_mensuel" name="loyer_mensuel" type="number" min="0.01" step="0.01"
                    value="<?= e(input('loyer_mensuel')) ?>" required>
            </label>
            <label for="caution">
                Caution demandée
                (Ar)
                <input id="caution" name="caution" type="number" min="0" step="0.01"
                    value="<?= e(input('caution', '0')) ?>" required>
            </label>
            <label
                class="checkbox-label full-width">
                <input type="checkbox" name="meuble" value="1"
                    <?= input('meuble') === '1' ? 'checked' : '' ?>>
                Ce bien est meublé
            </label>
            <label class="full-width"
                for="url_photo">
                Photo principale
                <span class="optional">
                    (facultatif)
                </span>
                <input id="url_photo"
                    name="url_photo" type="url" value="<?= e(input('url_photo')) ?>"
                    placeholder="https://exemple.com/photo.jpg">
                <small class="muted">
                    Adresse HTTPS d’une photo. Une
                    illustration est affichée en son absence.
                </small>
            </label>
        </div>
    </section>
    <div class="form-actions">
        <a class="button button-light" href="<?= e(base_url('/agent')) ?>">
            Annuler
        </a>
        <button
            class="button" type="submit">
            Publier le bien
            <span aria-hidden="true">
                ↗
            </span>
        </button>
    </div>
</form>
