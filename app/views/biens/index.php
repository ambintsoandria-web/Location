<section class="hero">
    <div class="hero-content">
        <span class="eyebrow hero-kicker">
            <span class="status-dot">
            </span>
            <?= e(traduire('catalog.hero_kicker')) ?>
        </span>
        <h1>
            <?= e(traduire('catalog.hero_title')) ?>
        </h1>
        <p>
            <?= e(traduire('catalog.hero_copy')) ?>
        </p>
        <a class="button button-white" href="#catalogue">
            <?= e(traduire('catalog.discover')) ?>
            <span aria-hidden="true">
                ↗
            </span>
        </a>
        <div class="hero-note">
            <span>
                <?= e(traduire('catalog.explore')) ?>
            </span>
            <span>
                <?= e(traduire('catalog.visit')) ?>
            </span>
            <span>
                <?= e(traduire('catalog.move_in')) ?>
            </span>
        </div>
    </div>
</section>
<form class="search-bar card" action="<?= e(base_url('/biens')) ?>" method="get">
    <label for="recherche">
        <span>
            <?= e(traduire('catalog.search')) ?>
        </span>
        <input id="recherche" name="q" type="search" value="<?= e($recherche) ?>" placeholder="<?= e(traduire('catalog.search_placeholder')) ?>">
    </label>
    <label for="quartier">
        <span>
            <?= e(traduire('catalog.district')) ?>
        </span>
        <select name="quartier" id="quartier">
            <option value="">
                <?= e(traduire('catalog.all_districts')) ?>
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
            <?= e(traduire('catalog.property_type')) ?>
        </span>
        <select name="type_bien" id="type_bien">
            <option value="">
                <?= e(traduire('catalog.all_types')) ?>
            </option>
            <?php foreach ($types as $typeBien): ?>
                <option value="<?= e($typeBien->code) ?>" <?= $type === $typeBien->code ? 'selected' : '' ?>>
                    <?= e(status_label($typeBien->code)) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label for="loyer_max">
        <span>
            <?= e(traduire('catalog.budget')) ?>
        </span>
        <input id="loyer_max" name="loyer_max" type="number" min="0" step="any" value="<?= e($maximum) ?>" placeholder="<?= e(traduire('catalog.max_budget')) ?>">
    </label>
    <button type="submit" class="button">
        <?= e(traduire('catalog.search_button')) ?>
        <span aria-hidden="true">
            →
        </span>
    </button>
</form>
<div class="section-heading catalog-heading" id="catalogue">
    <div>
        <span class="eyebrow">
            <?= e(traduire('catalog.tagline')) ?>
        </span>
        <h2>
            <?= e(traduire('catalog.title')) ?>
            <span class="heading-dot">
                .
            </span>
        </h2>
        <p class="muted">
            <?= e(traduire('catalog.available_count', ['count' => $total])) ?>
        </p>
    </div>
    <form class="sort-form" method="get" action="<?= e(base_url('/biens')) ?>">
        <?php foreach (['q' => $recherche, 'quartier' => $quartier, 'type_bien' => $type, 'loyer_max' => $maximum] as $key => $value): ?>
            <input type="hidden" name="<?= e($key) ?>" value="<?= e($value) ?>">
        <?php endforeach; ?>
        <label for="tri" class="sr-only">
            <?= e(traduire('catalog.sort_label')) ?>
        </label>
        <select name="tri" id="tri">
            <option value="recent" <?= $tri === 'recent' ? 'selected' : '' ?>>
                <?= e(traduire('catalog.sort_recent')) ?>
            </option>
            <option value="loyer_asc" <?= $tri === 'loyer_asc' ? 'selected' : '' ?>>
                <?= e(traduire('catalog.sort_rent_asc')) ?>
            </option>
            <option value="loyer_desc" <?= $tri === 'loyer_desc' ? 'selected' : '' ?>>
                <?= e(traduire('catalog.sort_rent_desc')) ?>
            </option>
            <option value="surface" <?= $tri === 'surface' ? 'selected' : '' ?>>
                <?= e(traduire('catalog.sort_area')) ?>
            </option>
        </select>
        <button class="button button-light button-small" type="submit">
            <?= e(traduire('catalog.sort_button')) ?>
        </button>
    </form>
</div>
<?php if ($quartier !== '' || $type !== '' || $maximum !== '' || $recherche !== ''): ?>
    <p class="filter-reset">
        <a href="<?= e(base_url('/biens')) ?>">
            <?= e(traduire('catalog.reset_filters')) ?>
        </a>
    </p>
<?php endif; ?>
<?php if (empty($results)): ?>
    <section class="card empty-state">
        <span class="empty-icon" aria-hidden="true">
            ⌂
        </span>
        <h3>
            <?= e(traduire('catalog.empty_title')) ?>
        </h3>
        <p>
            <?= e(traduire('catalog.empty_copy')) ?>
        </p>
        <a class="button button-light" href="<?= e(base_url('/biens')) ?>">
            <?= e(traduire('catalog.all_properties')) ?>
        </a>
    </section>
<?php else: ?>
    <div class="property-grid">
        <?php foreach ($results as $bien): ?>
            <article class="property-card card">
                <a class="property-image" href="<?= e(base_url('/biens/' . $bien->id)) ?>">
                    <img src="<?= e(photo_url($bien->photo)) ?>" alt="<?= e($bien->titre) ?>" loading="lazy">
                    <span class="badge disponible">
                        <?= e(traduire('catalog.available')) ?>
                    </span>
                    <span class="property-photo-count">
                        <?= e(traduire('catalog.photo_count', ['count' => $bien->photo_count])) ?>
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
                        <?= e($bien->quartier) ?>, <?= e(traduire('catalog.location')) ?>
                    </p>
                    <div class="property-features">
                        <span>
                            <?= e($bien->surface_m2) ?> m²
                        </span>
                        <span>
                            <?= e($bien->nb_pieces) ?> <?= e(traduire('property_form.rooms')) ?>
                        </span>
                        <span>
                            <?= e(traduire($bien->meuble ? 'catalog.furnished' : 'catalog.unfurnished')) ?>
                        </span>
                    </div>
                    <div class="property-bottom">
                        <div>
                            <strong>
                                <?= e(money($bien->loyer_mensuel)) ?>
                            </strong>
                            <small>
                                <?= e(traduire('catalog.per_month')) ?>
                            </small>
                        </div>
                        <a class="arrow-link" href="<?= e(base_url('/biens/' . $bien->id)) ?>" aria-label="<?= e(traduire('catalog.explore_property', ['title' => $bien->titre])) ?>">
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
    <nav class="pagination" aria-label="<?= e(traduire('catalog.pagination')) ?>">
        <?php if ($pageNumber > 1): ?>
            <a class="pagination-step" href="<?= e(base_url('/biens?' . http_build_query(['q' => $recherche, 'quartier' => $quartier, 'type_bien' => $type, 'loyer_max' => $maximum, 'tri' => $tri, 'page' => $pageNumber - 1]))) ?>" aria-label="<?= e(traduire('list.previous_page')) ?>"><?= e(traduire('list.previous')) ?></a>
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
            <a class="pagination-step" href="<?= e(base_url('/biens?' . http_build_query(['q' => $recherche, 'quartier' => $quartier, 'type_bien' => $type, 'loyer_max' => $maximum, 'tri' => $tri, 'page' => $pageNumber + 1]))) ?>" aria-label="<?= e(traduire('list.next_page')) ?>"><?= e(traduire('list.next')) ?></a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
<section class="benefits">
    <div>
        <span class="benefit-number">
            <?= e(traduire('catalog.benefit_explore')) ?>
        </span>
        <h3>
            <?= e(traduire('catalog.benefit_explore_title')) ?>
        </h3>
        <p>
            <?= e(traduire('catalog.benefit_explore_copy')) ?>
        </p>
    </div>
    <div>
        <span class="benefit-number">
            <?= e(traduire('catalog.benefit_meet')) ?>
        </span>
        <h3>
            <?= e(traduire('catalog.benefit_meet_title')) ?>
        </h3>
        <p>
            <?= e(traduire('catalog.benefit_meet_copy')) ?>
        </p>
    </div>
    <div>
        <span class="benefit-number">
            <?= e(traduire('catalog.benefit_live')) ?>
        </span>
        <h3>
            <?= e(traduire('catalog.benefit_live_title')) ?>
        </h3>
        <p>
            <?= e(traduire('catalog.benefit_live_copy')) ?>
        </p>
    </div>
</section>
