<a class="back-link" href="<?= e(base_url('/profil')) ?>">
    ← Retour à mon profil
</a>
<div class="section-heading">
    <div>
        <span class="eyebrow">
            VOTRE COMPTE
        </span>
        <h1>
            Modifier mon profil
        </h1>
        <p class="muted">
            Modifiez vos coordonnées et, si nécessaire, votre mot de passe.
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
                Prénom
                <input id="prenom" name="prenom" value="<?= e(input('prenom', $user->prenom)) ?>" required autocomplete="given-name">
            </label>
            <label for="nom">
                Nom
                <input id="nom" name="nom" value="<?= e(input('nom', $user->nom)) ?>" required autocomplete="family-name">
            </label>
            <label for="email">
                Adresse email
                <input id="email" name="email" type="email" value="<?= e(input('email', $user->pending_email ?: $user->email)) ?>" required autocomplete="email">
                <small class="muted">Une nouvelle adresse doit être confirmée depuis la boîte locale. L’ancienne reste active jusque-là.</small>
            </label>
            <label for="telephone">
                Téléphone
                <span class="optional">(facultatif)</span>
                <input id="telephone" name="telephone" type="tel" value="<?= e(input('telephone', $user->telephone ?? '')) ?>" autocomplete="tel">
            </label>
        </div>
    </section>
    <section class="card form-section">
        <h2>Modifier le mot de passe</h2>
        <p class="muted">
            Laissez ces champs vides pour conserver votre mot de passe actuel.
        </p>
        <div class="form-grid">
            <label for="ancien_mot_de_passe">
                Ancien mot de passe
                <input id="ancien_mot_de_passe" name="ancien_mot_de_passe" type="password" autocomplete="current-password">
            </label>
            <label for="nouveau_mot_de_passe">
                Nouveau mot de passe
                <input id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" type="password" minlength="8" maxlength="72" autocomplete="new-password">
                <small class="muted">Entre 8 et 72 caractères.</small>
            </label>
        </div>
    </section>
    <div class="form-actions">
        <a class="button button-light" href="<?= e(base_url('/profil')) ?>">Annuler</a>
        <button class="button" type="submit">
            Enregistrer les modifications
            <span aria-hidden="true">↗</span>
        </button>
    </div>
</form>

<form method="post" action="<?= e(base_url('/profil/preferences')) ?>" class="form-page">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <section class="card form-section">
        <h2>Préférences</h2>
        <p class="muted">
            Choisissez la langue de l’application et gérez la réception des notifications.
        </p>
        <?php if (!empty($preferencesError)): ?>
            <div class="alert alert-error" role="alert">
                <?= e($preferencesError) ?>
            </div>
        <?php endif; ?>
        <div class="form-grid">
            <label for="langue">
                Langue
                <?php $selectedLangue = input('langue', $preferences->langue); ?>
                <select id="langue" name="langue" required>
                    <option value="fr" <?= $selectedLangue === 'fr' ? 'selected' : '' ?>>Français</option>
                    <option value="mg" <?= $selectedLangue === 'mg' ? 'selected' : '' ?>>Malagasy</option>
                    <option value="en" <?= $selectedLangue === 'en' ? 'selected' : '' ?>>English</option>
                </select>
            </label>
            <div></div>
            <div>
                <input type="hidden" name="notification" value="0">
                <label class="checkbox-label" for="notification">
                    <input id="notification" type="checkbox" name="notification" value="1"
                        <?= input('notification', (string) $preferences->notification) === '1' ? 'checked' : '' ?>>
                    Activer les notifications
                </label>
            </div>
        </div>
    </section>
    <div class="form-actions">
        <a class="button button-light" href="<?= e(base_url('/profil')) ?>">Annuler</a>
        <button class="button" type="submit">
            Enregistrer les préférences
            <span aria-hidden="true">↗</span>
        </button>
    </div>
</form>
