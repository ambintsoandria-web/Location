<?php
$backPath = $isEdit ? '/biens/' . $bien->id : '/agent';
$formAction = $isEdit ? '/agent/biens/' . $bien->id : '/agent/biens';
$meubleDefault = $isEdit && $_SERVER['REQUEST_METHOD'] !== 'POST' && !empty($bien->meuble) ? '1' : '';
?>
<a class="back-link" href="<?= e(base_url($backPath)) ?>">
    <?= e(traduire($isEdit ? 'property_form.back_property' : 'property_form.back_dashboard')) ?>
</a>
<div class="section-heading">
    <div>
        <span class="eyebrow">
            <?= e(traduire('property_form.portfolio')) ?>
        </span>
        <h1>
            <?= e(traduire($isEdit ? 'property_form.edit_title' : 'property_form.add_title')) ?>
        </h1>
        <p class="muted">
            <?= e(traduire($isEdit ? 'property_form.edit_copy' : 'property_form.add_copy')) ?>
        </p>
    </div>
    <?php if (!$isEdit): ?>
        <span class="badge disponible">
            <?= e(traduire('property_form.publish_now')) ?>
        </span>
    <?php endif; ?>
</div>
<?php if ($error !== ''): ?>
    <div class="alert alert-error" role="alert">
        <?= e($error) ?>
    </div>
<?php endif; ?>
<form method="post" action="<?= e(base_url($formAction)) ?>" enctype="multipart/form-data" class="form-page" data-submit>
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <section class="card form-section">
        <div class="form-section-title">
            <span class="step-number">
                01
            </span>
            <div>
                <h2>
                    <?= e(traduire('property_form.intro_title')) ?>
                </h2>
                <p class="muted">
                    <?= e(traduire('property_form.intro_copy')) ?>
                </p>
            </div>
        </div>
        <div class="form-grid">
            <label class="full-width" for="titre">
                <?= e(traduire('property_form.ad_title')) ?>
                <input id="titre" name="titre"
                    value="<?= e(input('titre', $bien->titre ?? '')) ?>" required
                    placeholder="<?= e(traduire('property_form.ad_placeholder')) ?>">
            </label>
            <label for="type_bien">
                <?= e(traduire('property_form.type')) ?>
                <select id="type_bien" name="type_bien"
                    required>
                    <?php foreach ($types as $typeBien): ?>
                        <option value="<?= e($typeBien->code) ?>" <?= input('type_bien', $bien->type_bien ?? '') === $typeBien->code ? 'selected' : '' ?>>
                            <?= e(status_label($typeBien->code)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label for="quartier">
                <?= e(traduire('property_form.district')) ?>
                <input id="quartier" name="quartier"
                    value="<?= e(input('quartier', $bien->quartier ?? '')) ?>" required>
            </label>
            <label class="full-width" for="adresse">
                <?= e(traduire('property_form.address')) ?>
                <input id="adresse" name="adresse" value="<?= e(input('adresse', $bien->adresse ?? '')) ?>" required>
            </label>
            <label
                class="full-width" for="description">
                <?= e(traduire('property_form.description')) ?>
                <textarea id="description" name="description" rows="5"
                    placeholder="<?= e(traduire('property_form.description_placeholder')) ?>"><?= e(input('description', $bien->description ?? '')) ?></textarea>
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
                    <?= e(traduire('property_form.features_title')) ?>
                </h2>
                <p class="muted">
                    <?= e(traduire('property_form.features_copy')) ?>
                </p>
            </div>
        </div>
        <div class="form-grid">
            <label for="surface_m2">
                <?= e(traduire('property_form.area')) ?>
                <input id="surface_m2" name="surface_m2"
                    type="number" min="0.01" step="0.01" value="<?= e(input('surface_m2', (string) ($bien->surface_m2 ?? ''))) ?>" required>
            </label>
            <label
                for="nb_pieces">
                <?= e(traduire('property_form.rooms')) ?>
                <input id="nb_pieces" name="nb_pieces" type="number" min="1" step="1"
                    value="<?= e(input('nb_pieces', (string) ($bien->nb_pieces ?? '1'))) ?>" required>
            </label>
            <label for="loyer_mensuel">
                <?= e(traduire('property_form.monthly_rent')) ?>
                <input id="loyer_mensuel" name="loyer_mensuel" type="number" min="0.01" step="0.01"
                    value="<?= e(input('loyer_mensuel', (string) ($bien->loyer_mensuel ?? ''))) ?>" required>
            </label>
            <label for="caution">
                <?= e(traduire('property_form.deposit')) ?>
                <input id="caution" name="caution" type="number" min="0" step="0.01"
                    value="<?= e(input('caution', (string) ($bien->caution ?? '0'))) ?>" required>
            </label>
            <label
                class="checkbox-label full-width">
                <input type="checkbox" name="meuble" value="1"
                    <?= input('meuble', $meubleDefault) === '1' ? 'checked' : '' ?>>
                <?= e(traduire('property_form.furnished')) ?>
            </label>
        </div>
    </section>
    <section class="card form-section">
        <div class="form-section-title"><span class="step-number">03</span><div><h2><?= e(traduire('property_form.photos_title')) ?></h2><p class="muted"><?= e(traduire('property_form.photos_copy')) ?></p></div></div>
        <label class="upload-zone" for="photos">
            <strong><?= e(traduire($isEdit ? 'property_form.photos_edit' : 'property_form.photos_add')) ?></strong>
            <span><?= e(traduire('property_form.photos_help')) ?></span>
            <input id="photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple data-photo-input data-existing-photos="<?= e(count($photos)) ?>" aria-describedby="photo-feedback">
        </label>
        <p id="photo-feedback" class="photo-feedback" data-photo-feedback role="status"><?= e(traduire('property_form.photo_limit')) ?></p>
        <div class="photo-preview" data-photo-preview></div>
        <?php if ($isEdit && $photos): ?>
            <h3><?= e(traduire('property_form.current_photos')) ?></h3>
            <p class="muted"><?= e(traduire('property_form.remove_photos_help')) ?></p>
            <div class="photo-gallery photo-management">
                <?php foreach ($photos as $photo): ?>
                    <label class="photo-management-item">
                        <img src="<?= e(photo_url($photo->url_photo)) ?>" alt="<?= e($bien->titre) ?> — photo <?= e($photo->id) ?>" loading="lazy">
                        <span>
                            <input type="checkbox" name="remove_photos[]" value="<?= e($photo->id) ?>" <?= in_array((string) $photo->id, $removePhotoIds, true) ? 'checked' : '' ?>>
                            <?= e(traduire('property_form.remove')) ?>
                        </span>
                    </label>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
    <div class="form-actions">
        <a class="button button-light" href="<?= e(base_url($backPath)) ?>">
            <?= e(traduire('common.cancel')) ?>
        </a>
        <button
            class="button" type="submit">
            <?= e(traduire($isEdit ? 'common.save_changes' : 'property_form.publish')) ?>
            <span aria-hidden="true">
                ↗
            </span>
        </button>
    </div>
</form>
