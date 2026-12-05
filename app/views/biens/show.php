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
    <span class="badge disponible">
        Disponible
    </span>
</div>
<div class="detail-layout">
    <div>
        <div class="detail-image card">
            <img src="<?= e(photo_url(empty($photos) ? '' : $photos[0]->url_photo)) ?>" alt="<?= e($bien->titre) ?>">
        </div>
        <?php if (count($photos) > 1): ?>
            <div class="photo-gallery">
                <?php foreach ($photos as $photo): ?>
                    <a href="<?= e(photo_url($photo->url_photo)) ?>" target="_blank" rel="noopener noreferrer">
                        <img src="<?= e(photo_url($photo->url_photo)) ?>" alt="<?= e($bien->titre) ?> — photo <?= e($photo->id) ?>" loading="lazy">
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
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
        <?php if (($_SESSION['role'] ?? '') === 'CLIENT'): ?>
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
                    <input id="date_visite" name="date_visite" type="datetime-local" min="<?= e(date('Y-m-d\TH:i', time() + 60)) ?>" required>
                </label>
                <label for="message_client">
                    Un message pour l’agent
                    <span class="optional">
                        (facultatif)
                    </span>
                    <textarea id="message_client" name="message_client" rows="3" placeholder="Vos disponibilités, vos questions…"></textarea>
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
