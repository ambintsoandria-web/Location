<a class="back-link" href="<?= e(base_url('/admin/users')) ?>">
    ← Retour aux utilisateurs
</a>
<div class="section-heading">
    <div>
        <span class="eyebrow">
            ESPACE ADMINISTRATEUR
        </span>
        <h1>
            Ajouter un utilisateur
        </h1>
        <p class="muted">
            Créez un compte et attribuez-lui un rôle.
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
                Prénom
                <input id="prenom" name="prenom" value="<?= e(input('prenom')) ?>" required autocomplete="given-name">
            </label>
            <label for="nom">
                Nom
                <input id="nom" name="nom" value="<?= e(input('nom')) ?>" required autocomplete="family-name">
            </label>
            <label for="email">
                Adresse email
                <input id="email" name="email" type="email" value="<?= e(input('email')) ?>" required
                    autocomplete="email">
            </label>
            <label for="telephone">
                Téléphone
                <span class="optional">(facultatif)</span>
                <input id="telephone" name="telephone" type="tel" value="<?= e(input('telephone')) ?>"
                    autocomplete="tel">
            </label>
            <label for="role">
                Rôle
                <select id="role" name="role" required>
                    <?php foreach (['CLIENT' => 'Client', 'AGENT' => 'Agent'] as $value => $label): ?>
                        <option value="<?= e($value) ?>" <?= input('role', 'CLIENT') === $value ? 'selected' : '' ?>>
                            <?= e($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label for="mot_de_passe">
                Mot de passe
                <input id="mot_de_passe" name="mot_de_passe" type="password" minlength="8" maxlength="72" required
                    autocomplete="new-password">
                <small class="muted">Entre 8 et 72 caractères.</small>
            </label>
        </div>
    </section>
    <div class="form-actions">
        <a class="button button-light" href="<?= e(base_url('/admin/users')) ?>">Annuler</a>
        <button class="button" type="submit">
            Créer l’utilisateur
            <span aria-hidden="true">↗</span>
        </button>
    </div>
</form>
