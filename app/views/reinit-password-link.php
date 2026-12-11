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
            <?= e(traduire('auth.reset.new_password_title')) ?>
        </h2>
        <p class="muted">
            <?= e(traduire('auth.reset.new_password_copy')) ?>
        </p>
        <?php if (isset($error) && $error !== ''): ?>
            <div class="alert alert-error" role="alert">
                <?= e($error) ?>
            </div>
        <?php endif; ?>
        <form action="<?= e(base_url('/reinit-password-link')) ?>" method="post" class="form-stack">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="user_id" value="<?= e($user_id) ?>">
            <label for="mot_de_passe">
                <?= e(traduire('common.password')) ?>
                <input id="mot_de_passe" type="password" name="mot_de_passe" required
                    placeholder="<?= e(traduire('common.password_placeholder')) ?>">
            </label>
            <button class="button button-full" type="submit">
                <?= e(traduire('auth.reset.submit')) ?>
            </button>
        </form>
    </section>
</div>
