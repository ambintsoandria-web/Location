<?php if (!empty($_SESSION['user_id'])): ?>
    <a class="back-link" href="<?= e(base_url(dashboard_path())) ?>">
        ← <?= e(traduire('common.back_dashboard')) ?>
    </a>
<?php else: ?>
    <a class="back-link" href="<?= e(base_url('/biens')) ?>">
        ← <?= e(traduire('common.back_properties')) ?>
    </a>
<?php endif; ?>
<div class="section-heading">
    <div>
        <span class="eyebrow">
            <?= e(traduire('profile.user_eyebrow')) ?>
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
            <?= e(traduire('profile.edit_button')) ?>
            <span aria-hidden="true">↗</span>
        </a>
    <?php endif; ?>
</div>
<?php if ($isOwner): ?>
    <section class="card form-section">
        <h2><?= e(traduire('profile.email_verification')) ?></h2>
        <p><span class="badge <?= $profile->email_verifie ? 'actif' : 'en_attente' ?>"><?= e(traduire($profile->email_verifie ? 'profile.email_verified' : 'profile.email_unverified')) ?></span></p>
        <?php if ($profile->pending_email): ?><p><?= e(traduire('profile.pending_email', ['email' => $profile->pending_email])) ?></p><?php endif; ?>
        <?php if (!$profile->email_verifie || $profile->pending_email): ?>
            <a class="button" href="<?= e(base_url('/verification-email')) ?>"><?= e(traduire('profile.open_mailbox')) ?></a>
            <form method="post" action="<?= e(base_url('/resend-verification')) ?>">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <button class="button button-light" type="submit"><?= e(traduire('profile.resend_link')) ?></button>
            </form>
        <?php endif; ?>
    </section>
<?php endif; ?>
<section class="card form-section">
    <h2><?= e(traduire('profile.contact_details')) ?></h2>
    <div class="form-grid">
        <div>
            <span class="eyebrow"><?= e(traduire('profile.email_label')) ?></span>
            <p><a href="mailto:<?= e($profile->email) ?>"><?= e($profile->email) ?></a></p>
        </div>
        <div>
            <span class="eyebrow"><?= e(traduire('profile.phone_label')) ?></span>
            <p>
                <?php if ($profile->telephone): ?>
                    <a href="tel:<?= e($profile->telephone) ?>"><?= e($profile->telephone) ?></a>
                <?php else: ?>
                    <span class="muted"><?= e(traduire('common.not_provided')) ?></span>
                <?php endif; ?>
            </p>
        </div>
    </div>
</section>
