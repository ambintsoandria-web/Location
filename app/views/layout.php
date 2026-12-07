<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="theme-color" content="#2457eb">
        <title>
            <?= e($title ?? 'Gestion immobilière') ?>
            · Location
        </title>
        <link rel="stylesheet" href="<?= e(base_url('/assets/css/style.css')) ?>">
    </head>
    <body>
        <header class="site-header">
            <div class="header-inner">
                <a class="brand" href="<?= e(base_url()) ?>">
                    <span class="brand-symbol" aria-hidden="true">
                        ⌂
                    </span>
                    Location
                    <span class="brand-dot">
                        .
                    </span>
                </a>
                <nav class="main-nav" aria-label="Navigation principale">
                    <a href="<?= e(base_url('/biens')) ?>">
                        Explorer les biens
                    </a>
                    <?php if (!empty($_SESSION['user_id'])): ?>
                        <a class="nav-active" href="<?= e(base_url(dashboard_path())) ?>">
                            <?= ($_SESSION['role'] ?? '') === 'CLIENT' ? 'Mon espace' : 'Tableau de bord' ?>
                        </a>
                        <?php if (in_array($_SESSION['role'], ['ADMIN', 'AGENT'], true)): ?>
                            <a href="<?= e(base_url('/agent/biens/nouveau')) ?>">
                                Ajouter un bien
                            </a>
                        <?php endif; ?>
                        <?php if ($_SESSION['role'] == 'ADMIN'): ?>
                            <a href="<?= e(base_url('/admin/users')) ?>">
                                Les utilisateurs
                            </a>
                            <a href="<?= e(base_url('/admin/users/nouveau')) ?>">
                                Ajouter un utilisateur
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                </nav>
                <div class="header-actions">
                    <?php if (!empty($_SESSION['user_id'])): ?>
                        <a class="user-name" href="<?= e(base_url('/profil')) ?>">
                            <?= e($_SESSION['prenom'] ?? '') ?>
                        </a>
                        <form action="<?= e(base_url('/logout')) ?>" method="post">
                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                            <button class="button button-light button-small" type="submit">
                                Déconnexion
                            </button>
                        </form>
                    <?php else: ?>
                        <a class="login-link" href="<?= e(base_url('/login')) ?>">
                            Connexion
                        </a>
                        <a class="button button-small" href="<?= e(base_url('/register')) ?>">
                            Créer un compte
                            <span aria-hidden="true">
                                ↗
                            </span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </header>
        <main class="container">
            <?php if (!empty($_SESSION['flash'])): ?>
                <div class="alert alert-success" role="status">
                    <?= e($_SESSION['flash']) ?>
                </div>
                <?php unset($_SESSION['flash']); ?>
            <?php endif; ?>
            <?= $content ?>
        </main>
        <footer class="site-footer">
            <div class="container footer-inner">
                <span>
                    <strong>
                        Location.
                    </strong>
                    Un lieu pour chaque projet.
                </span>
                <span>
                    Gestion immobilière ·
                    <?= e(date('Y')) ?>
                </span>
            </div>
        </footer>
    </body>
</html>
