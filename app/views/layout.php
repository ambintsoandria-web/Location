<?php
$role = $_SESSION['role'] ?? '';
$connected = !empty($_SESSION['user_id']);
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$links = [];
if (in_array($role, ['AGENT', 'ADMIN'], true)) {
    $links = [
        '/agent' => 'Vue d’ensemble',
        '/agent/biens' => 'Mes biens',
        '/agent/visites' => 'Visites',
        '/agent/contrats' => 'Contrats',
        '/agent/loyers' => 'Loyers',
        '/agent/incidents' => 'Incidents',
    ];
    if ($role === 'ADMIN') {
        $links['/admin/users'] = 'Utilisateurs';
    }
} elseif ($role === 'CLIENT') {
    $links = [
        '/client' => 'Vue d’ensemble',
        '/client/logement' => 'Mon logement',
        '/client/visites' => 'Mes visites',
        '/client/loyers' => 'Mes loyers',
        '/client/incidents' => 'Mes incidents',
    ];
}
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="theme-color" content="#152e48">
        <title>
            <?= e($title ?? 'Gestion immobilière') ?>
            · Location
        </title>
        <link rel="stylesheet" href="<?= e(base_url('/assets/css/style.css')) ?>">
        <script src="<?= e(base_url('/assets/js/app.js')) ?>" nonce="<?= e(Flight::get('csp_nonce')) ?>" defer>
        </script>
    </head>
    <body class="<?= $connected ? 'is-connected' : 'is-public' ?>">
        <a class="skip-link" href="#main">
            Aller au contenu
        </a>
        <header class="site-header">
            <div class="header-inner">
                <a class="brand" href="<?= e(base_url($connected ? dashboard_path() : '/')) ?>" aria-label="Location, accueil">
                    <span class="brand-symbol" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="m4 10 8-6 8 6v10H4V10Z M9 20v-7h6v7" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span>
                        location
                        <span class="brand-dot">
                            .
                        </span>
                        <small>
                            DES LIEUX, DES LIENS.
                        </small>
                    </span>
                </a>
                <a class="catalog-nav <?= $path === base_url('/biens') || $path === base_url() ? 'current' : '' ?>" href="<?= e(base_url('/biens')) ?>">
                    Explorer les biens
                    <span aria-hidden="true">
                        ↗
                    </span>
                </a>
                <div class="header-actions">
                    <?php if ($connected): ?>
                        <?php if (in_array($role, ['AGENT', 'ADMIN'], true)): ?>
                            <a class="button button-small add-property" href="<?= e(base_url('/agent/biens/nouveau')) ?>">
                                + Ajouter un bien
                            </a>
                        <?php endif; ?>
                        <details class="account-menu">
                            <summary>
                                <span class="avatar">
                                    <?= e(mb_substr($_SESSION['prenom'] ?? 'U', 0, 1)) ?>
                                </span>
                                <span class="account-label">
                                    <?= e($_SESSION['prenom'] ?? 'Mon compte') ?>
                                    <small>
                                        <?= e(status_label($role)) ?>
                                    </small>
                                </span>
                                <span aria-hidden="true">
                                    ⌄
                                </span>
                            </summary>
                            <div class="account-panel">
                                <a href="<?= e(base_url('/profil')) ?>">
                                    Mon profil
                                </a>
                                <a href="<?= e(base_url('/profil/modifier')) ?>">
                                    Paramètres du compte
                                </a>
                                <form action="<?= e(base_url('/logout')) ?>" method="post">
                                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                    <button type="submit">
                                        Se déconnecter
                                    </button>
                                </form>
                            </div>
                        </details>
                    <?php else: ?>
                        <a class="login-link" href="<?= e(base_url('/login')) ?>">
                            Se connecter
                        </a>
                        <a class="button button-small" href="<?= e(base_url('/register')) ?>">
                            Créer un compte
                            <span aria-hidden="true">
                                ↗
                            </span>
                        </a>
                    <?php endif; ?>
                    <?php if ($links): ?>
                        <button class="menu-toggle" type="button" aria-controls="top-navigation" aria-expanded="false" aria-label="Ouvrir le menu">
                            ☰
                        </button>
                    <?php endif; ?>
                </div>
            </div>
            <?php if ($links): ?>
                <div class="navigation-bar" id="top-navigation">
                    <nav class="main-nav" aria-label="Navigation principale">
                        <?php foreach ($links as $url => $label): ?>
                            <a href="<?= e(base_url($url)) ?>" <?= $path === base_url($url) || (!in_array($url, ['/agent', '/client'], true) && strpos($path, base_url($url) . '/') === 0) ? 'aria-current="page"' : '' ?>>
                                <?= e($label) ?>
                            </a>
                        <?php endforeach; ?>
                        <?php if (in_array($role, ['AGENT', 'ADMIN'], true)): ?>
                            <a class="nav-create-mobile" href="<?= e(base_url('/agent/biens/nouveau')) ?>">
                                + Ajouter un bien
                            </a>
                        <?php endif; ?>
                    </nav>
                    <span class="workspace-label">
                        <span class="status-dot">
                        </span>
                        Votre espace
                        <?= $role === 'CLIENT' ? 'personnel' : 'de gestion' ?>
                    </span>
                </div>
            <?php endif; ?>
        </header>
        <main class="container" id="main">
            <?php if (!empty($_SESSION['flash'])): ?>
                <div class="alert alert-success" role="status">
                    <span aria-hidden="true">
                        ✓
                    </span>
                    <?= e($_SESSION['flash']) ?>
                </div>
                <?php unset($_SESSION['flash']); ?>
            <?php endif; ?>
            <?= $content ?>
        </main>
        <footer class="site-footer">
            <div class="container footer-inner">
                <a class="footer-brand" href="<?= e(base_url()) ?>">
                    location.
                </a>
                <span>
                    Un lieu pour chaque projet.
                </span>
                <span class="footer-right">
                    Antananarivo ·
                    <?= e(date('Y')) ?>
                    <span aria-hidden="true">
                        —
                    </span>
                    Gestion immobilière
                </span>
            </div>
        </footer>
    </body>
</html>
