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
            HEUREUX DE VOUS RETROUVER
        </span>
        <h2>
            Connectez-vous
        </h2>
        <p class="muted">
            Accédez à votre espace personnel.
        </p>
        <?php if ($error !== ''): ?>
            <div class="alert alert-error" role="alert">
                <?= e($error) ?>
            </div>
        <?php endif; ?>
        <form action="<?= e(base_url('/login')) ?>" method="post" class="form-stack">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <label for="email">
                Adresse email
                <input id="email" type="email" name="email" value="<?= e(input('email')) ?>" required
                    autocomplete="email" placeholder="vous@exemple.com">
            </label>
            <label for="mot_de_passe">
                <span>Mot de passe</span>
                <a href="<?= e(base_url('/reinit-password')) ?>">
                    Mot de passe oublié ?
                </a>

                <input id="mot_de_passe" type="password" name="mot_de_passe" required autocomplete="current-password"
                    placeholder="Votre mot de passe">
            </label>
            <button class="button button-full" type="submit">
                Se connecter
                <span aria-hidden="true">
                    →
                </span>
            </button>
        </form>
        <p class="auth-switch">
            Pas encore de compte ?
            <a href="<?= e(base_url('/register')) ?>">
                Créer un compte
            </a>
        </p>
    </section>
</div>
