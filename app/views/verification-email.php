<a class="back-link" href="<?= e(base_url('/profil')) ?>">← Mon profil</a>
<section class="card confirmation-card">
    <span class="eyebrow">BOÎTE EMAIL LOCALE · DÉMONSTRATION</span>
    <h1>Vérifiez votre adresse email</h1>
    <p><strong><?= e($user->pending_email ?: $user->email) ?></strong></p>
    <?php if ($user->pending_email): ?>
        <p>L’adresse actuelle <?= e($user->email) ?> reste active jusqu’à la confirmation de la nouvelle.</p><?php endif; ?>
    <?php if ($user->email_verifie && !$user->pending_email): ?>
        <div class="alert alert-success">Votre adresse email est vérifiée.</div>
    <?php else: ?>
        <?php if ($mail && $mail['email'] === ($user->pending_email ?: $user->email)): ?>
            <div class="info-box">
                <h2><?= e($mail['subject']) ?></h2>
                <p>Cliquez sur le lien ci-dessous pour confirmer votre adresse. Ce lien est valable 24 heures et ne peut être
                    utilisé qu’une fois.</p><a class="button" href="<?= e($mail['link']) ?>">Vérifier mon adresse email</a>
            </div>
        <?php endif; ?>
        <form method="post" action="<?= e(base_url('/resend-verification')) ?>" class="form-actions">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <button class="button button-light" type="submit">Générer un nouveau lien</button>
        </form>
    <?php endif; ?>
</section>