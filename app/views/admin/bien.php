<?php
$backPath = $isEdit ? '/biens/' . $bien->id : '/admin';
$formAction = $isEdit ? '/admin/biens/' . $bien->id : '/admin/biens';
$meubleDefault = $isEdit && $_SERVER['REQUEST_METHOD'] !== 'POST' && !empty($bien->meuble) ? '1' : '';
?>
<a class="back-link" href="<?= e(base_url($backPath)) ?>">
    <?= $isEdit ? '← Retour au bien' : '← Retour au tableau de bord' ?>
</a>
<div class="section-heading">
    <div>
        <span class="eyebrow">
            VOTRE PORTEFEUILLE
        </span>
        <h1>
            <?= $isEdit ? 'Modifier le bien' : 'Ajouter un bien' ?>
        </h1>
        <p class="muted">
            <?= $isEdit ? 'Mettez à jour les informations de ce bien.' : 'Les bonnes informations font les bonnes rencontres.' ?>
        </p>
    </div>
    <?php if (!$isEdit): ?>
        <span class="badge disponible">
            Publication immédiate
        </span>
    <?php endif; ?>
</div>
<?php if ($error !== ''): ?>
    <div class="alert alert-error" role="alert">
        <?= e($error) ?>
    </div>
<?php endif; ?>
<form method="post" action="<?= e(base_url($formAction)) ?>" enctype="multipart/form-data" class="form-page"
    data-submit>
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
                <input id="titre" name="titre" value="<?= e(input('titre', $bien->titre ?? '')) ?>" required
                    placeholder="Un appartement lumineux au cœur du quartier">
            </label>
            <label for="type_bien">
                Type de
                bien
                <select id="type_bien" name="type_bien" required>
                    <?php foreach ($types as $typeBien): ?>
                        <option value="<?= e($typeBien->code) ?>" <?= input('type_bien', $bien->type_bien ?? '') === $typeBien->code ? 'selected' : '' ?>>
                            <?= e($typeBien->libelle) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label for="quartier">
                Quartier
                <input id="quartier" name="quartier" value="<?= e(input('quartier', $bien->quartier ?? '')) ?>"
                    required>
            </label>
            <label class="full-width" for="adresse">
                Adresse
                complète
                <input id="adresse" name="adresse" value="<?= e(input('adresse', $bien->adresse ?? '')) ?>" required>
            </label>
            <label class="full-width" for="description">
                Description
                <textarea id="description" name="description" rows="5"
                    placeholder="Disposition, luminosité, équipements, proximité…"><?= e(input('description', $bien->description ?? '')) ?></textarea>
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
                <input id="surface_m2" name="surface_m2" type="number" min="0.01" step="0.01"
                    value="<?= e(input('surface_m2', (string) ($bien->surface_m2 ?? ''))) ?>" required>
            </label>
            <label for="nb_pieces">
                Nombre de pièces
                <input id="nb_pieces" name="nb_pieces" type="number" min="1" step="1"
                    value="<?= e(input('nb_pieces', (string) ($bien->nb_pieces ?? '1'))) ?>" required>
            </label>
            <label for="loyer_mensuel">
                Loyer mensuel
                (Ar)
                <input id="loyer_mensuel" name="loyer_mensuel" type="number" min="0.01" step="0.01"
                    value="<?= e(input('loyer_mensuel', (string) ($bien->loyer_mensuel ?? ''))) ?>" required>
            </label>
            <label for="caution">
                Caution demandée
                (Ar)
                <input id="caution" name="caution" type="number" min="0" step="0.01"
                    value="<?= e(input('caution', (string) ($bien->caution ?? '0'))) ?>" required>
            </label>
            <label class="checkbox-label full-width">
                <input type="checkbox" name="meuble" value="1" <?= input('meuble', $meubleDefault) === '1' ? 'checked' : '' ?>>
                Ce bien est meublé
            </label>
        </div>
    </section>
    <section class="card form-section">
        <div class="form-section-title"><span class="step-number">03</span>
            <div>
                <h2>La première impression, en images</h2>
                <p class="muted">Ajoutez plusieurs photos depuis votre ordinateur. La première photo sert de couverture.
                </p>
            </div>
        </div>
        <label class="upload-zone" for="photos">
            <strong><?= $isEdit ? 'Complétez la visite en images' : 'Faites découvrir votre bien' ?></strong>
            <span>Choisissez vos photos sur cet appareil · JPG, PNG ou WEBP · 5 Mo par photo</span>
            <input id="photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple
                data-photo-input data-existing-photos="<?= e(count($photos)) ?>" aria-describedby="photo-feedback">
        </label>
        <p id="photo-feedback" class="photo-feedback" data-photo-feedback role="status">10 photos maximum par bien.
            Aucun lien externe à renseigner.</p>
        <div class="photo-preview" data-photo-preview></div>
        <?php if ($isEdit && $photos): ?>
            <h3>Photos actuelles</h3>
            <p class="muted">Cochez les photos que vous souhaitez supprimer.</p>
            <div class="photo-gallery photo-management">
                <?php foreach ($photos as $photo): ?>
                    <label class="photo-management-item">
                        <img src="<?= e(photo_url($photo->url_photo)) ?>"
                            alt="<?= e($bien->titre) ?> — photo <?= e($photo->id) ?>" loading="lazy">
                        <span>
                            <input type="checkbox" name="remove_photos[]" value="<?= e($photo->id) ?>" <?= in_array((string) $photo->id, $removePhotoIds, true) ? 'checked' : '' ?>>
                            Supprimer
                        </span>
                    </label>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
    <div class="form-actions">
        <a class="button button-light" href="<?= e(base_url($backPath)) ?>">
            Annuler
        </a>
        <button class="button" type="submit">
            <?= $isEdit ? 'Enregistrer les modifications' : 'Publier le bien' ?>
            <span aria-hidden="true">
                ↗
            </span>
        </button>
    </div>
</form>