<div class="auth-layout">
    <section class="auth-story">
        <span class="eyebrow">
            <?= e(traduire('auth.register.story_eyebrow')) ?>
        </span>
        <h1>
            <?= e(traduire('auth.register.story_title')) ?>
        </h1>
        <p>
            <?= e(traduire('auth.register.story_copy')) ?>
        </p>
        <img src="<?= e(base_url('/assets/images/property.svg')) ?>" alt="<?= e(traduire('auth.register.story_eyebrow')) ?>" width="600" height="390">
        <div class="story-caption">
            <span class="status-dot">
            </span>
            <?= e(traduire('auth.register.story_caption')) ?>
        </div>
    </section>
    <section class="auth-card card">
        <span class="eyebrow">
            <?= e(traduire('auth.register.eyebrow')) ?>
        </span>
        <h2>
            <?= e(traduire('auth.register.title')) ?>
        </h2>
        <p class="muted">
            <?= e(traduire('auth.register.subtitle')) ?>
        </p>
        <?php if ($error !== ''): ?>
            <div class="alert alert-error" role="alert">
                <?= e($error) ?>
            </div>
        <?php endif; ?>
        <form method="post" action="<?= e(base_url('/register')) ?>" class="form-stack">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <div class="form-grid">
                <label for="prenom">
                    <?= e(traduire('common.first_name')) ?>
                    <input id="prenom" name="prenom" value="<?= e(input('prenom')) ?>" required autocomplete="given-name">
                </label>
                <label for="nom">
                    <?= e(traduire('common.last_name')) ?>
                    <input id="nom" name="nom" value="<?= e(input('nom')) ?>" required autocomplete="family-name">
                </label>
            </div>
            <label for="email">
                <?= e(traduire('common.email')) ?>
                <input id="email" name="email" type="email" value="<?= e(input('email')) ?>" required autocomplete="email" placeholder="<?= e(traduire('common.email_placeholder')) ?>">
            </label>
            <label for="telephone">
                <?= e(traduire('common.phone')) ?>
                <span class="optional">
                    <?= e(traduire('common.optional')) ?>
                </span>
                <input id="telephone" name="telephone" type="tel" value="<?= e(input('telephone')) ?>" autocomplete="tel">
            </label>
            <label for="mot_de_passe">
                <?= e(traduire('common.password')) ?>
                <input id="mot_de_passe" name="mot_de_passe" type="password" minlength="8" maxlength="72" required autocomplete="new-password" placeholder="<?= e(traduire('common.register_password_placeholder')) ?>">
            </label>
            <button class="button button-full" type="submit">
                <?= e(traduire('auth.register.submit')) ?>
                <span aria-hidden="true">
                    →
                </span>
            </button>
        </form>
        <p class="auth-switch">
            <?= e(traduire('auth.register.has_account')) ?>
            <a href="<?= e(base_url('/login')) ?>">
                <?= e(traduire('common.login')) ?>
            </a>
        </p>
    </section>
</div>
