<a class="back-link" href="<?= e(base_url('/profil')) ?>">← <?= e(traduire('common.profile')) ?></a>
<section class="card confirmation-card">
    <span class="eyebrow"><?= e(traduire('verification.demo_label')) ?></span>
    <h1><?= e(traduire('verification.title')) ?></h1>
    <p><strong><?= e($user->pending_email ?: $user->email) ?></strong></p>
    <?php if ($user->pending_email): ?>
        <p><?= e(traduire('verification.current_email_note', ['email' => $user->email])) ?></p><?php endif; ?>
    <?php if ($user->email_verifie && !$user->pending_email): ?>
        <div class="alert alert-success"><?= e(traduire('verification.success')) ?></div>
    <?php else: ?>
        <?php if ($mail && $mail['email'] === ($user->pending_email ?: $user->email)): ?>
            <div class="info-box">
                <h2><?= e(traduire('verification.email_subject')) ?></h2>
                <p><?= e(traduire('verification.instructions')) ?></p><a class="button" href="<?= e($mail['link']) ?>"><?= e(traduire('verification.action')) ?></a>
            </div>
        <?php endif; ?>
        <form method="post" action="<?= e(base_url('/resend-verification')) ?>" class="form-actions">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <button class="button button-light" type="submit"><?= e(traduire('verification.generate_link')) ?></button>
        </form>
    <?php endif; ?>
</section>