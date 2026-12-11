<a class="back-link" href="<?= e(base_url('/profil')) ?>">
    ← Retour à mon profil
</a>
<div class="section-heading">
    <div>
        <span class="eyebrow">
            <?= e(traduire('profile.eyebrow')) ?>
        </span>
        <h1>
            <?= e(traduire('profile.edit_title')) ?>
        </h1>
        <p class="muted">
            <?= e(traduire('profile.edit_copy')) ?>
        </p>
    </div>
</div>
<?php if ($error !== ''): ?>
    <div class="alert alert-error" role="alert">
        <?= e($error) ?>
    </div>
<?php endif; ?>
<form method="post" action="<?= e(base_url('/profil/modifier')) ?>" class="form-page">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <section class="card form-section">
        <div class="form-grid">
            <label for="prenom">
                <?= e(traduire('common.first_name')) ?>
                <input id="prenom" name="prenom" value="<?= e(input('prenom', $user->prenom)) ?>" required autocomplete="given-name">
            </label>
            <label for="nom">
                <?= e(traduire('common.last_name')) ?>
                <input id="nom" name="nom" value="<?= e(input('nom', $user->nom)) ?>" required autocomplete="family-name">
            </label>
            <label for="email">
                <?= e(traduire('common.email')) ?>
                <input id="email" name="email" type="email" value="<?= e(input('email', $user->pending_email ?: $user->email)) ?>" required autocomplete="email">
                <small class="muted"><?= e(traduire('profile.email_change_note')) ?></small>
            </label>
            <label for="telephone">
                <?= e(traduire('common.phone')) ?>
                <span class="optional"><?= e(traduire('common.optional')) ?></span>
                <input id="telephone" name="telephone" type="tel" value="<?= e(input('telephone', $user->telephone ?? '')) ?>" autocomplete="tel">
            </label>
        </div>
    </section>
    <section class="card form-section">
        <h2><?= e(traduire('profile.password_title')) ?></h2>
        <p class="muted">
            <?= e(traduire('profile.password_note')) ?>
        </p>
        <div class="form-grid">
            <label for="ancien_mot_de_passe">
                <?= e(traduire('common.old_password')) ?>
                <input id="ancien_mot_de_passe" name="ancien_mot_de_passe" type="password" autocomplete="current-password">
            </label>
            <label for="nouveau_mot_de_passe">
                <?= e(traduire('common.new_password')) ?>
                <input id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" type="password" minlength="8" maxlength="72" autocomplete="new-password">
                <small class="muted"><?= e(traduire('profile.password_length')) ?></small>
            </label>
        </div>
    </section>
    <div class="form-actions">
        <a class="button button-light" href="<?= e(base_url('/profil')) ?>"><?= e(traduire('common.cancel')) ?></a>
        <button class="button" type="submit">
            <?= e(traduire('common.save_changes')) ?>
            <span aria-hidden="true">↗</span>
        </button>
    </div>
</form>

<form method="post" action="<?= e(base_url('/profil/preferences')) ?>" class="form-page">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <section class="card form-section">
        <h2><?= e(traduire('profile.preferences_title')) ?></h2>
        <p class="muted">
            <?= e(traduire('profile.preferences_copy')) ?>
        </p>
        <?php if (!empty($preferencesError)): ?>
            <div class="alert alert-error" role="alert">
                <?= e($preferencesError) ?>
            </div>
        <?php endif; ?>
        <div class="form-grid">
            <label for="langue">
                <?= e(traduire('profile.language')) ?>
                <?php $selectedLangue = input('langue', $preferences->langue); ?>
                <select id="langue" name="langue" required>
                    <option value="fr" <?= $selectedLangue === 'fr' ? 'selected' : '' ?>><?= e(traduire('profile.language.fr')) ?></option>
                    <option value="mg" <?= $selectedLangue === 'mg' ? 'selected' : '' ?>><?= e(traduire('profile.language.mg')) ?></option>
                    <option value="en" <?= $selectedLangue === 'en' ? 'selected' : '' ?>><?= e(traduire('profile.language.en')) ?></option>
                </select>
            </label>
            <div></div>
            <div>
                <input type="hidden" name="notification" value="0">
                <label class="checkbox-label" for="notification">
                    <input id="notification" type="checkbox" name="notification" value="1"
                        <?= input('notification', (string) $preferences->notification) === '1' ? 'checked' : '' ?>>
                    <?= e(traduire('profile.notifications')) ?>
                </label>
            </div>
        </div>
    </section>
    <div class="form-actions">
        <a class="button button-light" href="<?= e(base_url('/profil')) ?>"><?= e(traduire('common.cancel')) ?></a>
        <button class="button" type="submit">
            <?= e(traduire('common.save_preferences')) ?>
            <span aria-hidden="true">↗</span>
        </button>
    </div>
</form>
