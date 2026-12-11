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
            Mot de passe oublié ?
        </h2>
        <p class="muted">
            Saisissez votre adresse email et nous vous enverra un lien pour réinitialiser votre mot de passe.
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
                Adresse email
                <input id="email" type="email" name="email" value="<?= e(input('email')) ?>" required
                    autocomplete="email" placeholder="vous@exemple.com">
            </label>
            <button class="button button-full" type="submit">
                <?= (isset($envoye) && $envoye) ? "Renvoyer" : "Envoyer" ?> le lien
            </button>
        </form>
        <p class="auth-switch">
            Vous vous souvenez du mot de passe ?
            <a href="<?= e(base_url('/login')) ?>">
                Se connecter
            </a>
        </p>
    </section>
</div>
