<?php if (!empty($_SESSION['user_id'])): ?>
    <a class="back-link" href="<?= e(base_url(dashboard_path())) ?>">
        ← Retour au tableau de bord
    </a>
<?php else: ?>
    <a class="back-link" href="<?= e(base_url('/biens')) ?>">
        ← Retour aux biens
    </a>
<?php endif; ?>
<div class="section-heading">
    <div>
        <span class="eyebrow">
            PROFIL UTILISATEUR
        </span>
        <h1>
            <?= e($profile->prenom . ' ' . $profile->nom) ?>
        </h1>
        <p class="muted">
            <?= e(status_label($profile->role)) ?>
        </p>
    </div>
    <?php if ($isOwner): ?>
        <a class="button" href="<?= e(base_url('/profil/modifier')) ?>">
            Modifier mon profil
            <span aria-hidden="true">↗</span>
        </a>
    <?php endif; ?>
</div>
<?php if ($isOwner): ?>
    <section class="card form-section">
        <h2>Vérification de l’adresse email</h2>
        <p><span class="badge <?= $profile->email_verifie ? 'actif' : 'en_attente' ?>"><?= $profile->email_verifie ? 'Adresse vérifiée' : 'Adresse non vérifiée' ?></span></p>
        <?php if ($profile->pending_email): ?><p>Nouvelle adresse en attente : <strong><?= e($profile->pending_email) ?></strong>. Votre ancienne adresse reste active jusqu’à la confirmation.</p><?php endif; ?>
        <?php if (!$profile->email_verifie || $profile->pending_email): ?>
            <a class="button" href="<?= e(base_url('/verification-email')) ?>">Ouvrir ma boîte email locale</a>
            <form method="post" action="<?= e(base_url('/resend-verification')) ?>">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <button class="button button-light" type="submit">Renvoyer le lien</button>
            </form>
        <?php endif; ?>
    </section>
<?php endif; ?>
<section class="card form-section">
    <h2>Coordonnées</h2>
    <div class="form-grid">
        <div>
            <span class="eyebrow">Adresse email</span>
            <p><a href="mailto:<?= e($profile->email) ?>"><?= e($profile->email) ?></a></p>
        </div>
        <div>
            <span class="eyebrow">Téléphone</span>
            <p>
                <?php if ($profile->telephone): ?>
                    <a href="tel:<?= e($profile->telephone) ?>"><?= e($profile->telephone) ?></a>
                <?php else: ?>
                    <span class="muted">Non renseigné</span>
                <?php endif; ?>
            </p>
        </div>
    </div>
</section>
