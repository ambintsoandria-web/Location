<a class="back-link" href="<?= e(base_url('/biens')) ?>">
    ← Retour aux biens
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
                Modifier le bien
            </a>
        <?php } ?>
        <?php if ($isAdmin) { ?>
            <form method="post" action="<?= e(base_url('/admin/biens/' . $bien->id . '/delete')) ?>" data-confirm="Supprimer definitivement ce bien et ses visites ? Cette action est irreversible.">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <button class="button button-small button-danger" type="submit">Supprimer définitivement</button>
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
            <div class="carousel-track" data-carousel-track tabindex="0" aria-label="Photos de <?= e($bien->titre) ?>">
                <?php if (!$photos): ?>
                    <figure class="carousel-slide">
                        <img src="<?= e(photo_url('')) ?>" alt="Aucune photo disponible pour <?= e($bien->titre) ?>">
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
                    aria-label="Photo précédente">‹</button>
                <button class="carousel-control carousel-next" type="button" data-carousel-next
                    aria-label="Photo suivante">›</button>
                <div class="carousel-indicators" role="group" aria-label="Choisir une photo">
                    <?php foreach ($photos as $index => $photo): ?>
                        <button type="button" data-carousel-indicator="<?= e($index) ?>"
                            aria-label="Afficher la photo <?= e($index + 1) ?>"
                            aria-current="<?= $index === 0 ? 'true' : 'false' ?>"></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <script src="<?= e(base_url('/assets/js/carousel.js')) ?>" nonce="<?= e(Flight::get('csp_nonce')) ?>"
            defer></script>
        <?php if (strpos($bien->reference, 'DEMO-') === 0): ?>
            <p class="photo-feedback">Photos d’illustration · Bien de démonstration</p><?php endif; ?>
        <section class="card detail-info">
            <h2>
                Un espace à découvrir
            </h2>
            <div class="detail-features">
                <div>
                    <strong>
                        <?= e($bien->surface_m2) ?>
                        m²
                    </strong>
                    <span>
                        Surface habitable
                    </span>
                </div>
                <div>
                    <strong>
                        <?= e($bien->nb_pieces) ?>
                    </strong>
                    <span>
                        Pièces
                    </span>
                </div>
                <div>
                    <strong>
                        <?= $bien->meuble ? 'Oui' : 'Non' ?>
                    </strong>
                    <span>
                        Meublé
                    </span>
                </div>
            </div>
            <h3>
                À propos du bien
            </h3>
            <p class="preserve-lines muted">
                <?= e($bien->description ?: 'Contactez votre agent lors de la visite pour en savoir plus sur ce bien.') ?>
            </p>
            <h3>
                Localisation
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
            LOYER MENSUEL
        </span>
        <div class="large-price">
            <?= e(money($bien->loyer_mensuel)) ?>
            <small>
                / mois
            </small>
        </div>
        <div class="deposit-line">
            <span>
                Caution
            </span>
            <strong>
                <?= e(money($bien->caution)) ?>
            </strong>
        </div>
        <hr>
        <?php if ($bien->statut !== 'DISPONIBLE'): ?>
            <h3>
                Ce bien n’est plus disponible
            </h3>
            <p class="muted">
                Les demandes de visite sont fermées pour ce bien.
            </p>
        <?php elseif (($_SESSION['role'] ?? '') === 'CLIENT'): ?>
            <h3>
                Envie de vous projeter ?
            </h3>
            <p class="muted">
                Proposez un créneau. Votre agent confirmera la visite.
            </p>
            <form class="form-stack" method="post" action="<?= e(base_url('/client/biens/' . $bien->id . '/visites')) ?>">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <label for="date_visite">
                    Date et heure souhaitées
                    <input id="date_visite" name="date_visite" type="datetime-local"
                        min="<?= e(date('Y-m-d\TH:i', time() + 60)) ?>" required>
                </label>
                <label for="message_client">
                    Un message pour l’agent
                    <span class="optional">
                        (facultatif)
                    </span>
                    <textarea id="message_client" name="message_client" rows="3"
                        placeholder="Vos disponibilités, vos questions…"></textarea>
                </label>
                <button class="button button-full" type="submit">
                    Demander une visite →
                </button>
            </form>
        <?php elseif (empty($_SESSION['user_id'])): ?>
            <h3>
                Votre visite commence ici
            </h3>
            <p class="muted">
                Connectez-vous pour proposer une date de visite à votre agent.
            </p>
            <a class="button button-full" href="<?= e(base_url('/login')) ?>">
                Se connecter pour visiter
            </a>
            <p class="auth-switch">
                Nouveau ici ?
                <a href="<?= e(base_url('/register')) ?>">
                    Créer un compte
                </a>
            </p>
        <?php else: ?>
            <p class="muted">
                Les demandes de visite sont accessibles depuis un compte client.
            </p>
        <?php endif; ?>
        <p class="booking-note">
            Une demande simple, un échange direct.
        </p>
    </aside>
</div>