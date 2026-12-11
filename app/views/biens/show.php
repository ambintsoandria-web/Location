<a class="back-link" href="<?= e(base_url('/biens')) ?>">
    <?= e(traduire('property_detail.back')) ?>
</a>
<div class="section-heading">
    <div>
        <span class="eyebrow">
            <?= e($bien->reference) ?>
            ·
            <?= e(status_label($bien->type_bien)) ?>
        </span>
        <h1>
            <?= e($bien->titre) ?>
        </h1>
        <p class="muted">
            <?= e($bien->quartier) ?>
            ·
            <?= e($bien->adresse) ?>
        </p>
    </div>
    <div class="detail-actions">
        <?php if ($isOwner || $isAdmin) { ?>
            <a class="button button-small" href="<?= e(base_url('/agent/biens/' . $bien->id . '/modifier')) ?>">
                <?= e(traduire('property_detail.edit')) ?>
            </a>
        <?php } ?>
        <?php if ($isAdmin) { ?>
            <form method="post" action="<?= e(base_url('/admin/biens/' . $bien->id . '/delete')) ?>" data-confirm="<?= e(traduire('property_detail.delete_confirm')) ?>">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <button class="button button-small button-danger" type="submit"><?= e(traduire('property_detail.delete')) ?></button>
            </form>
        <?php } ?>
        <span class="badge <?= e(strtolower($bien->statut)) ?>">
            <?= e(status_label($bien->statut)) ?>
        </span>
    </div>
</div>
<div class="detail-layout">
    <div>
        <div class="property-carousel card" data-carousel>
            <div class="carousel-track" data-carousel-track tabindex="0" aria-label="<?= e(traduire('property_detail.photos', ['title' => $bien->titre])) ?>">
                <?php if (!$photos): ?>
                    <figure class="carousel-slide">
                        <img src="<?= e(photo_url('')) ?>" alt="<?= e(traduire('property_detail.no_photo', ['title' => $bien->titre])) ?>">
                    </figure>
                <?php else: ?>
                    <?php foreach ($photos as $index => $photo): ?>
                        <figure class="carousel-slide">
                            <img src="<?= e(photo_url($photo->url_photo)) ?>"
                                alt="<?= e($bien->titre) ?> — photo <?= e($index + 1) ?>" <?= $index === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
                        </figure>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <?php if (count($photos) > 1): ?>
                <button class="carousel-control carousel-previous" type="button" data-carousel-previous
                    aria-label="<?= e(traduire('property_detail.previous_photo')) ?>">‹</button>
                <button class="carousel-control carousel-next" type="button" data-carousel-next
                    aria-label="<?= e(traduire('property_detail.next_photo')) ?>">›</button>
                <div class="carousel-indicators" role="group" aria-label="<?= e(traduire('property_detail.choose_photo')) ?>">
                    <?php foreach ($photos as $index => $photo): ?>
                        <button type="button" data-carousel-indicator="<?= e($index) ?>"
                            aria-label="<?= e(traduire('property_detail.show_photo', ['number' => $index + 1])) ?>"
                            aria-current="<?= $index === 0 ? 'true' : 'false' ?>"></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <script src="<?= e(base_url('/assets/js/carousel.js')) ?>" nonce="<?= e(Flight::get('csp_nonce')) ?>"
            defer></script>
        <?php if (strpos($bien->reference, 'DEMO-') === 0): ?>
            <p class="photo-feedback"><?= e(traduire('property_detail.demo_photos')) ?></p><?php endif; ?>
        <section class="card detail-info">
            <h2>
                <?= e(traduire('property_detail.discover_space')) ?>
            </h2>
            <div class="detail-features">
                <div>
                    <strong>
                        <?= e($bien->surface_m2) ?>
                        m²
                    </strong>
                    <span>
                        <?= e(traduire('property_detail.living_area')) ?>
                    </span>
                </div>
                <div>
                    <strong>
                        <?= e($bien->nb_pieces) ?>
                    </strong>
                    <span>
                        <?= e(traduire('property_detail.rooms')) ?>
                    </span>
                </div>
                <div>
                    <strong>
                        <?= e(traduire($bien->meuble ? 'property_detail.furnished_yes' : 'property_detail.furnished_no')) ?>
                    </strong>
                    <span>
                        <?= e(traduire('property_detail.furnished')) ?>
                    </span>
                </div>
            </div>
            <h3>
                <?= e(traduire('property_detail.about')) ?>
            </h3>
            <p class="preserve-lines muted">
                <?= e($bien->description ?: traduire('property_detail.contact_agent')) ?>
            </p>
            <h3>
                <?= e(traduire('property_detail.location')) ?>
            </h3>
            <p class="muted">
                <?= e($bien->adresse) ?>
                ,
                <?= e($bien->quartier) ?>
            </p>
        </section>
    </div>
    <aside class="card booking-card">
        <span class="eyebrow">
            <?= e(traduire('property_detail.monthly_rent')) ?>
        </span>
        <div class="large-price">
            <?= e(money($bien->loyer_mensuel)) ?>
            <small>
                <?= e(traduire('catalog.per_month')) ?>
            </small>
        </div>
        <div class="deposit-line">
            <span>
                <?= e(traduire('property_detail.deposit')) ?>
            </span>
            <strong>
                <?= e(money($bien->caution)) ?>
            </strong>
        </div>
        <hr>
        <?php if ($bien->statut !== 'DISPONIBLE'): ?>
            <h3>
                <?= e(traduire('property_detail.unavailable')) ?>
            </h3>
            <p class="muted">
                <?= e(traduire('property_detail.closed')) ?>
            </p>
        <?php elseif (($_SESSION['role'] ?? '') === 'CLIENT'): ?>
            <h3>
                <?= e(traduire('property_detail.project')) ?>
            </h3>
            <p class="muted">
                <?= e(traduire('property_detail.project_copy')) ?>
            </p>
            <form class="form-stack" method="post" action="<?= e(base_url('/client/biens/' . $bien->id . '/visites')) ?>">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <label for="date_visite">
                    <?= e(traduire('property_detail.date_time')) ?>
                    <input id="date_visite" name="date_visite" type="datetime-local"
                        min="<?= e(date('Y-m-d\TH:i', time() + 60)) ?>" required>
                </label>
                <label for="message_client">
                    <?= e(traduire('property_detail.agent_message')) ?>
                    <span class="optional">
                        <?= e(traduire('common.optional')) ?>
                    </span>
                    <textarea id="message_client" name="message_client" rows="3"
                        placeholder="<?= e(traduire('property_detail.message_placeholder')) ?>"></textarea>
                </label>
                <button class="button button-full" type="submit">
                    <?= e(traduire('property_detail.request_visit')) ?>
                </button>
            </form>
        <?php elseif (empty($_SESSION['user_id'])): ?>
            <h3>
                <?= e(traduire('property_detail.visit_starts')) ?>
            </h3>
            <p class="muted">
                <?= e(traduire('property_detail.login_prompt')) ?>
            </p>
            <a class="button button-full" href="<?= e(base_url('/login')) ?>">
                <?= e(traduire('property_detail.login_to_visit')) ?>
            </a>
            <p class="auth-switch">
                <?= e(traduire('property_detail.new_here')) ?>
                <a href="<?= e(base_url('/register')) ?>">
                    <?= e(traduire('common.create_account')) ?>
                </a>
            </p>
        <?php else: ?>
            <p class="muted">
                <?= e(traduire('property_detail.client_only')) ?>
            </p>
        <?php endif; ?>
        <p class="booking-note">
            <?= e(traduire('property_detail.booking_note')) ?>
        </p>
    </aside>
</div>