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
            <?= e(traduire('auth.login.eyebrow')) ?>
        </span>
        <h2>
            <?= e(traduire('auth.login.title')) ?>
        </h2>
        <p class="muted">
            <?= e(traduire('auth.login.subtitle')) ?>
        </p>
        <?php if ($error !== ''): ?>
            <div class="alert alert-error" role="alert">
                <?= e($error) ?>
            </div>
        <?php endif; ?>
        <form action="<?= e(base_url('/login')) ?>" method="post" class="form-stack">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <label for="email">
                <?= e(traduire('common.email')) ?>
                <input id="email" type="email" name="email" value="<?= e(input('email')) ?>" required
                    autocomplete="email" placeholder="<?= e(traduire('common.email_placeholder')) ?>">
            </label>
            <label for="mot_de_passe">
                <span><?= e(traduire('common.password')) ?></span>
                <a href="<?= e(base_url('/reinit-password')) ?>">
                    <?= e(traduire('common.forgot_password')) ?>
                </a>

                <input id="mot_de_passe" type="password" name="mot_de_passe" required autocomplete="current-password"
                    placeholder="<?= e(traduire('common.password_placeholder')) ?>">
            </label>
            <button class="button button-full" type="submit">
                <?= e(traduire('common.login')) ?>
                <span aria-hidden="true">
                    →
                </span>
            </button>
        </form>
        <p class="auth-switch">
            <?= e(traduire('auth.login.no_account')) ?>
            <a href="<?= e(base_url('/register')) ?>">
                <?= e(traduire('common.create_account')) ?>
            </a>
        </p>
    </section>
</div>
