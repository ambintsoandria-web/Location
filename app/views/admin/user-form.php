<a class="back-link" href="<?= e(base_url('/admin/users')) ?>">
    ← <?= e(traduire('nav.users')) ?>
</a>
<div class="section-heading">
    <div>
        <span class="eyebrow">
            <?= e(traduire('admin.workspace')) ?>
        </span>
        <h1>
            <?= e(traduire('admin.add_user')) ?>
        </h1>
        <p class="muted">
            <?= e(traduire('admin.create_user_copy')) ?>
        </p>
    </div>
</div>
<?php if ($error !== ''): ?>
    <div class="alert alert-error" role="alert">
        <?= e($error) ?>
    </div>
<?php endif; ?>
<form method="post" action="<?= e(base_url('/admin/users')) ?>" class="form-page">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <section class="card form-section">
        <div class="form-grid">
            <label for="prenom">
                <?= e(traduire('common.first_name')) ?>
                <input id="prenom" name="prenom" value="<?= e(input('prenom')) ?>" required autocomplete="given-name">
            </label>
            <label for="nom">
                <?= e(traduire('common.last_name')) ?>
                <input id="nom" name="nom" value="<?= e(input('nom')) ?>" required autocomplete="family-name">
            </label>
            <label for="email">
                <?= e(traduire('common.email')) ?>
                <input id="email" name="email" type="email" value="<?= e(input('email')) ?>" required
                    autocomplete="email">
            </label>
            <label for="telephone">
                <?= e(traduire('common.phone')) ?>
                <span class="optional"><?= e(traduire('common.optional')) ?></span>
                <input id="telephone" name="telephone" type="tel" value="<?= e(input('telephone')) ?>"
                    autocomplete="tel">
            </label>
            <label for="role">
                <?= e(traduire('admin.role')) ?>
                <select id="role" name="role" required>
                    <?php foreach (['CLIENT' => 'CLIENT', 'AGENT' => 'AGENT'] as $value => $label): ?>
                        <option value="<?= e($value) ?>" <?= input('role', 'CLIENT') === $value ? 'selected' : '' ?>>
                            <?= e(status_label($label)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label for="mot_de_passe">
                <?= e(traduire('common.password')) ?>
                <input id="mot_de_passe" name="mot_de_passe" type="password" minlength="8" maxlength="72" required
                    autocomplete="new-password">
                <small class="muted"><?= e(traduire('profile.password_length')) ?></small>
            </label>
        </div>
    </section>
    <div class="form-actions">
        <a class="button button-light" href="<?= e(base_url('/admin/users')) ?>"><?= e(traduire('common.cancel')) ?></a>
        <button class="button" type="submit">
            <?= e(traduire('admin.create_user')) ?>
            <span aria-hidden="true">↗</span>
        </button>
    </div>
</form>
