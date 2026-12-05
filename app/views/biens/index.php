<section class="hero">
    <div class="hero-content">
        <span class="eyebrow">
            <span class="status-dot">
            </span>
            VOTRE PROCHAIN CHAPITRE
        </span>
        <h1>
            Le bon endroit.
            <br>
            <span>
                Pour vous.
            </span>
        </h1>
        <p>
            Un studio pour commencer, une maison pour grandir.
            <br>
            Découvrez des biens qui correspondent à votre vie.
        </p>
        <div class="hero-note">
            <span aria-hidden="true">
                ✓
            </span>
            Des biens disponibles · Des visites en toute simplicité
        </div>
    </div>
    <div class="hero-visual" aria-hidden="true">
        <img src="<?= e(base_url('/assets/images/property.svg')) ?>" alt="">
        <div class="floating-note">
            <span class="floating-icon">
                ⌂
            </span>
            <div>
                <strong>
                    Votre futur chez-vous
                </strong>
                <small>
                    À quelques clics d’une visite
                </small>
            </div>
        </div>
    </div>
</section>
<form class="search-bar card" action="<?= e(base_url('/biens')) ?>" method="get">
    <label for="quartier">
        Quartier
        <select name="quartier" id="quartier">
            <option value="">
                Tous les quartiers
            </option>
            <?php foreach ($quartiers as $item): ?>
                <option value="<?= e($item) ?>" <?= $quartier === $item ? 'selected' : '' ?>>
                    <?= e($item) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label for="type_bien">
        Type de bien
        <select name="type_bien" id="type_bien">
            <option value="">
                Tous les types
            </option>
            <?php foreach ($types as $typeBien): ?>
                <option value="<?= e($typeBien->code) ?>" <?= $type === $typeBien->code ? 'selected' : '' ?>>
                    <?= e($typeBien->libelle) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label for="loyer_max">
        Budget maximum / mois
        <input id="loyer_max" name="loyer_max" type="number" min="0" step="any" value="<?= e($maximum) ?>"
            placeholder="Montant en Ar">
    </label>
    <button type="submit" class="button">
        Rechercher
        <span aria-hidden="true">
            →
        </span>
    </button>
</form>
<div class="section-heading catalog-heading">
    <div>
        <span class="eyebrow">
            FAITES PLACE À VOS ENVIES
        </span>
        <h2>
            Les biens disponibles
        </h2>
    </div>
    <span class="result-count">
        <?= e(count($results)) ?>
        résultat
        <?= count($results) > 1 ? 's' : '' ?>
    </span>
</div>
<?php if ($quartier !== '' || $type !== '' || $maximum !== ''): ?>
    <p class="filter-reset">
        <a href="<?= e(base_url('/biens')) ?>">
            Effacer les filtres ×
        </a>
    </p>
<?php endif; ?>
<?php if (empty($results)): ?>
    <section class="card empty-state">
        <div class="empty-icon" aria-hidden="true">
            ⌂
        </div>
        <h3>
            Aucun bien pour le moment
        </h3>
        <p>
            Essayez d’autres critères ou revenez découvrir les prochaines annonces.
        </p>
        <a class="button button-light" href="<?= e(base_url('/biens')) ?>">
            Voir tous les biens
        </a>
    </section>
<?php else: ?>
    <div class="property-grid">
        <?php foreach ($results as $bien): ?>

            <article class="property-card card">
                <a class="property-image" href="<?= e(base_url('/biens/' . $bien->id)) ?>">
                    <img src="<?= e(photo_url($bien->photo)) ?>" alt="<?= e($bien->titre) ?>" loading="lazy">
                    <span class="badge disponible">
                        Disponible
                    </span>
                    <span class="property-type">
                        <?= e(status_label($bien->type_bien)) ?>
                    </span>
                </a>
                <div class="property-body">
                    <p class="property-location">
                        <span aria-hidden="true">
                            ⌖
                        </span>
                        <?= e($bien->quartier) ?>
                    </p>
                    <h3>
                        <a href="<?= e(base_url('/biens/' . $bien->id)) ?>">
                            <?= e($bien->titre) ?>
                        </a>
                    </h3>
                    <div class="property-features">
                        <span>
                            <?= e($bien->surface_m2) ?>
                            m²
                        </span>
                        <span>
                            <?= e($bien->nb_pieces) ?>
                            pièce
                            <?= $bien->nb_pieces > 1 ? 's' : '' ?>
                        </span>
                        <span>
                            <?= $bien->meuble ? 'Meublé' : 'Non meublé' ?>
                        </span>
                    </div>
                    <div class="property-bottom">
                        <div>
                            <strong>
                                <?= e(money($bien->loyer_mensuel)) ?>
                            </strong>
                            <small>
                                / mois
                            </small>
                        </div>
                        <a class="arrow-link" href="<?= e(base_url('/biens/' . $bien->id)) ?>"
                            aria-label="<?= e('Voir ' . $bien->titre) ?>">
                            ↗
                        </a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<section class="benefits">
    <div>
        <span class="benefit-number">
            01
        </span>
        <h3>
            Trouvez votre bien
        </h3>
        <p>
            Filtrez par quartier, type et budget.
        </p>
    </div>
    <div>
        <span class="benefit-number">
            02
        </span>
        <h3>
            Rencontrez votre agent
        </h3>
        <p>
            Demandez une visite depuis l’annonce.
        </p>
    </div>
    <div>
        <span class="benefit-number">
            03
        </span>
        <h3>
            Installez-vous sereinement
        </h3>
        <p>
            Suivez votre bail et vos loyers en ligne.
        </p>
    </div>
</section>