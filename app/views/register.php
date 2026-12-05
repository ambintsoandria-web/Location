<div class="auth-layout">
    <section class="auth-story">
        <span class="eyebrow">
            BIENVENUE CHEZ LOCATION
        </span>
        <h1>
            Votre prochain
            <br>
            chez-vous commence ici.
        </h1>
        <p>
            Créez votre compte pour demander des visites et suivre votre location au quotidien.
        </p>
        <img src="<?= e(base_url('/assets/images/property.svg')) ?>" alt="Illustration d’une résidence moderne" width="600" height="390">
        <div class="story-caption">
            <span class="status-dot">
            </span>
            Un espace personnel, toutes vos démarches.
        </div>
    </section>
    <section class="auth-card card">
        <span class="eyebrow">
            FAISONS CONNAISSANCE
        </span>
        <h2>
            Créer un compte
        </h2>
        <p class="muted">
            Quelques informations, puis à vous les visites.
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
                    Prénom
                    <input id="prenom" name="prenom" value="<?= e(input('prenom')) ?>" required autocomplete="given-name">
                </label>
                <label for="nom">
                    Nom
                    <input id="nom" name="nom" value="<?= e(input('nom')) ?>" required autocomplete="family-name">
                </label>
            </div>
            <label for="email">
                Adresse email
                <input id="email" name="email" type="email" value="<?= e(input('email')) ?>" required autocomplete="email" placeholder="vous@exemple.com">
            </label>
            <label for="telephone">
                Téléphone
                <span class="optional">
                    (facultatif)
                </span>
                <input id="telephone" name="telephone" type="tel" value="<?= e(input('telephone')) ?>" autocomplete="tel">
            </label>
            <label for="mot_de_passe">
                Mot de passe
                <input id="mot_de_passe" name="mot_de_passe" type="password" minlength="8" maxlength="72" required autocomplete="new-password" placeholder="Au moins 8 caractères">
            </label>
            <button class="button button-full" type="submit">
                Créer mon compte
                <span aria-hidden="true">
                    →
                </span>
            </button>
        </form>
        <p class="auth-switch">
            Déjà un compte ?
            <a href="<?= e(base_url('/login')) ?>">
                Se connecter
            </a>
        </p>
    </section>
</div>
