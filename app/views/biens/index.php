<section class="hero">
    <div class="hero-content">
        <span class="eyebrow hero-kicker">
            <span class="status-dot">
            </span>
            L’IMMOBILIER, À VOTRE RYTHME
        </span>
        <h1>
            Des lieux à vivre.
            <br>
            <em>
                Des projets à construire.
            </em>
        </h1>
        <p>
            Un appartement lumineux, une maison pour se retrouver.
            <br>
            Trouvez votre place, nous vous accompagnons pour la suite.
        </p>
        <a class="button button-white" href="#catalogue">
            Découvrir les biens
            <span aria-hidden="true">
                ↗
            </span>
        </a>
        <div class="hero-note">
            <span>
                01. Explorez
            </span>
            <span>
                02. Visitez
            </span>
            <span>
                03. Installez-vous
            </span>
        </div>
    </div>
</section>
<form class="search-bar card" action="<?= e(base_url('/biens')) ?>" method="get">
    <label for="recherche">
        <span>
            VOTRE RECHERCHE
        </span>
        <input id="recherche" name="q" type="search" value="<?= e($recherche) ?>" placeholder="Un quartier, un bien…">
    </label>
    <label for="quartier">
        <span>
            LE QUARTIER
        </span>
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
        <span>
            LE TYPE DE BIEN
        </span>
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
        <span>
            VOTRE BUDGET / MOIS
        </span>
        <input id="loyer_max" name="loyer_max" type="number" min="0" step="any" value="<?= e($maximum) ?>" placeholder="Maximum en Ar">
    </label>
    <button type="submit" class="button">
        Rechercher
        <span aria-hidden="true">
            →
        </span>
    </button>
</form>
<div class="section-heading catalog-heading" id="catalogue">
    <div>
        <span class="eyebrow">
            UNE ADRESSE QUI VOUS RESSEMBLE
        </span>
        <h2>
            À vous de trouver votre place
            <span class="heading-dot">
                .
            </span>
        </h2>
        <p class="muted">
            <?= e($total) ?>
            bien
            <?= $total > 1 ? 's' : '' ?>
            disponible
            <?= $total > 1 ? 's' : '' ?>
            pour votre recherche.
        </p>
    </div>
    <form class="sort-form" method="get" action="<?= e(base_url('/biens')) ?>">
        <?php foreach (['q' => $recherche, 'quartier' => $quartier, 'type_bien' => $type, 'loyer_max' => $maximum] as $key => $value): ?>
            <input type="hidden" name="<?= e($key) ?>" value="<?= e($value) ?>">
        <?php endforeach; ?>
        <label for="tri" class="sr-only">
            Trier les biens
        </label>
        <select name="tri" id="tri">
            <option value="recent" <?= $tri === 'recent' ? 'selected' : '' ?>>
                Les plus récents
            </option>
            <option value="loyer_asc" <?= $tri === 'loyer_asc' ? 'selected' : '' ?>>
                Loyer croissant
            </option>
            <option value="loyer_desc" <?= $tri === 'loyer_desc' ? 'selected' : '' ?>>
                Loyer décroissant
            </option>
            <option value="surface" <?= $tri === 'surface' ? 'selected' : '' ?>>
                Les plus spacieux
            </option>
        </select>
        <button class="button button-light button-small" type="submit">
            Trier
        </button>
    </form>
</div>
<?php if ($quartier !== '' || $type !== '' || $maximum !== '' || $recherche !== ''): ?>
    <p class="filter-reset">
        <a href="<?= e(base_url('/biens')) ?>">
            Réinitialiser les filtres ×
        </a>
    </p>
<?php endif; ?>
<?php if (empty($results)): ?>
    <section class="card empty-state">
        <span class="empty-icon" aria-hidden="true">
            ⌂
        </span>
        <h3>
            Le bon bien se fait encore attendre
        </h3>
        <p>
            Essayez un autre quartier ou élargissez votre budget pour découvrir plus d’adresses.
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
                    <span class="property-photo-count">
                        <?= e($bien->photo_count) ?>
                        photo<?= $bien->photo_count > 1 ? 's' : '' ?>
                    </span>
                </a>
                <div class="property-body">
                    <div class="property-overline">
                        <span>
                            <?= e(status_label($bien->type_bien)) ?>
                        </span>
                        <span>
                            <?= e($bien->reference) ?>
                        </span>
                    </div>
                    <h3>
                        <a href="<?= e(base_url('/biens/' . $bien->id)) ?>">
                            <?= e($bien->titre) ?>
                        </a>
                    </h3>
                    <p class="property-location">
                        <span aria-hidden="true">
                            ⌖
                        </span>
                        <?= e($bien->quartier) ?>, Antananarivo
                    </p>
                    <div class="property-features">
                        <span>
                            <?= e($bien->surface_m2) ?> m²
                        </span>
                        <span>
                            <?= e($bien->nb_pieces) ?>
                            pièce<?= $bien->nb_pieces > 1 ? 's' : '' ?>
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
                        <a class="arrow-link" href="<?= e(base_url('/biens/' . $bien->id)) ?>" aria-label="<?= e('Découvrir ' . $bien->titre) ?>">
                            ↗
                        </a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php if ($pages > 1): ?>
    <?php $visiblePages = pagination_pages($pageNumber, $pages); ?>
    <nav class="pagination" aria-label="Pages du catalogue">
        <?php if ($pageNumber > 1): ?>
            <a class="pagination-step" href="<?= e(base_url('/biens?' . http_build_query(['q' => $recherche, 'quartier' => $quartier, 'type_bien' => $type, 'loyer_max' => $maximum, 'tri' => $tri, 'page' => $pageNumber - 1]))) ?>" aria-label="Page précédente">‹ Précédent</a>
        <?php endif; ?>
        <?php if ($visiblePages[0] > 1): ?>
            <span class="pagination-gap" aria-hidden="true">…</span>
        <?php endif; ?>
        <?php foreach ($visiblePages as $number): ?>
            <a href="<?= e(base_url('/biens?' . http_build_query(['q' => $recherche, 'quartier' => $quartier, 'type_bien' => $type, 'loyer_max' => $maximum, 'tri' => $tri, 'page' => $number]))) ?>" <?= $number === $pageNumber ? 'aria-current="page"' : '' ?>>
                <?= e($number) ?>
            </a>
        <?php endforeach; ?>
        <?php if ($visiblePages[count($visiblePages) - 1] < $pages): ?>
            <span class="pagination-gap" aria-hidden="true">…</span>
        <?php endif; ?>
        <?php if ($pageNumber < $pages): ?>
            <a class="pagination-step" href="<?= e(base_url('/biens?' . http_build_query(['q' => $recherche, 'quartier' => $quartier, 'type_bien' => $type, 'loyer_max' => $maximum, 'tri' => $tri, 'page' => $pageNumber + 1]))) ?>" aria-label="Page suivante">Suivant ›</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
<section class="benefits">
    <div>
        <span class="benefit-number">
            01 — EXPLORER
        </span>
        <h3>
            Tout commence par une envie.
        </h3>
        <p>
            Des filtres simples pour trouver une adresse qui correspond à votre quotidien.
        </p>
    </div>
    <div>
        <span class="benefit-number">
            02 — RENCONTRER
        </span>
        <h3>
            Projetez-vous, pour de vrai.
        </h3>
        <p>
            Choisissez votre créneau et rencontrez votre agent lors d’une visite.
        </p>
    </div>
    <div>
        <span class="benefit-number">
            03 — HABITER
        </span>
        <h3>
            Un seul espace. L’esprit léger.
        </h3>
        <p>
            Votre bail, vos loyers et vos échanges sont réunis au même endroit.
        </p>
    </div>
</section>
