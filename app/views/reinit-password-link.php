<div class="auth-layout">
    <section class="auth-story">
        <span class="eyebrow">
            VOTRE IMMOBILIER, SIMPLEMENT
        </span>
        <h1>
            Un chez-vous.
            <br>
            Tout commence ici.
        </h1>
        <p>
            Vos visites, votre logement et vos échanges avec votre agent. Tout est réuni dans un seul espace.
        </p>
        <img src="<?= e(base_url('/assets/images/property.svg')) ?>" alt="Illustration d’une résidence moderne"
            width="600" height="390">
        <div class="story-caption">
            <span class="status-dot">
            </span>
            De la première visite à votre installation.
        </div>
    </section>
    <section class="auth-card card">
        <span class="eyebrow">
            RÉINITIALISATION DU MOT DE PASSE
        </span>
        <h2>
            Réinitialisation du mot de passe
        </h2>
        <p class="muted">
            Saisissez votre nouveau mot de passe.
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
                Mot de passe
                <input id="mot_de_passe" type="password" name="mot_de_passe" required
                    placeholder="Votre mot de passe">
            </label>
            <button class="button button-full" type="submit">
                Réinitialiser le mot de passe
            </button>
        </form>
    </section>
</div>
