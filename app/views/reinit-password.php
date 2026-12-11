<div class="auth-layout">
    <section class="auth-story">
        <span class="eyebrow">
            <?= e(traduire('auth.login.story_eyebrow')) ?>
        </span>
        <h1>
            <?= e(traduire('auth.login.story_title')) ?>
        </h1>
        <p>
            <?= e(traduire('auth.login.story_copy')) ?>
        </p>
        <img src="<?= e(base_url('/assets/images/property.svg')) ?>" alt="<?= e(traduire('auth.login.story_eyebrow')) ?>"
            width="600" height="390">
        <div class="story-caption">
            <span class="status-dot">
            </span>
            <?= e(traduire('auth.login.story_caption')) ?>
        </div>
    </section>
    <section class="auth-card card">
        <span class="eyebrow">
            <?= e(traduire('auth.reset.eyebrow')) ?>
        </span>
        <h2>
            <?= e(traduire('auth.reset.title')) ?>
        </h2>
        <p class="muted">
            <?= e(traduire('auth.reset.copy')) ?>
        </p>
        <?php if (isset($success) && $success !== ''): ?>
            <div class="alert alert-success" role="status">
                <?= e($success) ?>
            </div>
        <?php endif; ?>
        <?php if (isset($error) && $error !== ''): ?>
            <div class="alert alert-error" role="alert">
                <?= e($error) ?>
            </div>
        <?php endif; ?>
        <form action="<?= e(base_url('/reinit-password')) ?>" method="post" class="form-stack">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <label for="email">
                <?= e(traduire('common.email')) ?>
                <input id="email" type="email" name="email" value="<?= e(input('email')) ?>" required
                    autocomplete="email" placeholder="<?= e(traduire('common.email_placeholder')) ?>">
            </label>
            <button class="button button-full" type="submit">
                <?= e(traduire(isset($envoye) && $envoye ? 'auth.reset.resend' : 'auth.reset.send')) ?>
            </button>
        </form>
        <p class="auth-switch">
            <?= e(traduire('auth.reset.remember')) ?>
            <a href="<?= e(base_url('/login')) ?>">
                <?= e(traduire('common.login')) ?>
            </a>
        </p>
    </section>
</div>
