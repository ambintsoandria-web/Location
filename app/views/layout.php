<?php
$role = $_SESSION['role'] ?? '';
$connected = !empty($_SESSION['user_id']);
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$links = [];

if ($role === 'ADMIN') {
    $links = [
        '/admin' => 'nav.dashboard',
        '/admin/biens' => 'nav.all_properties',
        '/admin/visites' => 'nav.all_visits',
        '/admin/contrats' => 'nav.all_contracts',
        '/admin/loyers' => 'nav.all_rents',
        '/admin/users' => 'nav.users',
        '/admin/journal' => 'nav.journal',
        '/admin/corbeille' => 'nav.trash',
    ];
} elseif ($role === 'AGENT') {
    $links = [
        '/agent' => 'nav.dashboard',
        '/agent/biens' => 'nav.my_properties',
        '/agent/visites' => 'nav.visits',
        '/agent/contrats' => 'nav.contracts',
        '/agent/loyers' => 'nav.rents',
        '/agent/incidents' => 'nav.incidents',
    ];
} elseif ($role === 'CLIENT') {
    $links = [
        '/client' => 'nav.dashboard',
        '/client/logement' => 'nav.my_housing',
        '/client/visites' => 'nav.my_visits',
        '/client/loyers' => 'nav.my_rents',
        '/client/incidents' => 'nav.my_incidents',
    ];
}
?>
<!DOCTYPE html>
<html lang="<?= e($_SESSION['langue'] ?? 'fr') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#152e48">
    <title><?= e($title ?? traduire('app.title')) ?> · Location</title>
    <link rel="stylesheet" href="<?= e(base_url('/assets/css/style.css')) ?>">
    <script src="<?= e(base_url('/assets/js/app.js')) ?>" nonce="<?= e(Flight::get('csp_nonce')) ?>" defer></script>
</head>

<body class="<?= $connected ? 'is-connected' : 'is-public' ?>">
    <a class="skip-link" href="#main"><?= e(traduire('common.skip_navigation')) ?></a>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="<?= e(base_url($connected ? dashboard_path() : '/')) ?>"
                aria-label="<?= e(traduire('brand.home')) ?>">
                <span class="brand-symbol" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="m4 10 8-6 8 6v10H4V10Z M9 20v-7h6v7" stroke="currentColor" stroke-width="1.6"
                            stroke-linejoin="round" />
                    </svg>
                </span>
                <span>
                    location<span class="brand-dot">.</span>
                    <small><?= e(traduire('brand.tagline')) ?></small>
                </span>
            </a>
            <a class="catalog-nav <?= $path === base_url('/biens') || $path === base_url() ? 'current' : '' ?>"
                href="<?= e(base_url('/biens')) ?>">
                <?= e(traduire('common.explore_properties')) ?> <span aria-hidden="true">↗</span>
            </a>
            <div class="header-actions">
                <?php if ($connected): ?>
                    <?php if ($role === 'AGENT'): ?>
                        <a class="button button-small add-property" href="<?= e(base_url('/agent/biens/nouveau')) ?>">+
                            <?= e(traduire('common.add_property')) ?></a>
                    <?php endif; ?>
                    <details class="account-menu">
                        <summary>
                            <span class="avatar"><?= e(mb_substr($_SESSION['prenom'] ?? 'U', 0, 1)) ?></span>
                            <span class="account-label">
                                <?= e($_SESSION['prenom'] ?? 'Mon compte') ?>
                                <small><?= e(status_label($role)) ?></small>
                            </span>
                            <span aria-hidden="true">⌄</span>
                        </summary>
                        <div class="account-panel">
                            <a href="<?= e(base_url('/profil')) ?>"><?= e(traduire('common.profile')) ?></a>
                            <a
                                href="<?= e(base_url('/profil/modifier')) ?>"><?= e(traduire('common.account_settings')) ?></a>
                            <form action="<?= e(base_url('/logout')) ?>" method="post">
                                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                <button type="submit"><?= e(traduire('common.logout')) ?></button>
                            </form>
                        </div>
                    </details>
                <?php else: ?>
                    <a class="login-link" href="<?= e(base_url('/login')) ?>"><?= e(traduire('common.login')) ?></a>
                    <a class="button button-small" href="<?= e(base_url('/register')) ?>">
                        <?= e(traduire('common.create_account')) ?> <span aria-hidden="true">↗</span>
                    </a>
                <?php endif; ?>
                <?php if ($links): ?>
                    <button class="menu-toggle" type="button" aria-controls="top-navigation" aria-expanded="false"
                        aria-label="<?= e(traduire('common.open_menu')) ?>">☰</button>
                <?php endif; ?>
            </div>
        </div>
        <?php if ($links): ?>
            <div class="navigation-bar" id="top-navigation">
                <nav class="main-nav" aria-label="<?= e(traduire('common.main_navigation')) ?>">
                    <?php foreach ($links as $url => $label): ?>
                        <a href="<?= e(base_url($url)) ?>" <?= $path === base_url($url) || (!in_array($url, ['/admin', '/agent', '/client'], true) && strpos($path, base_url($url) . '/') === 0) ? 'aria-current="page"' : '' ?>>
                            <?= e(traduire($label)) ?>
                        </a>
                    <?php endforeach; ?>
                    <?php if ($role === 'AGENT'): ?>
                        <a class="nav-create-mobile" href="<?= e(base_url('/agent/biens/nouveau')) ?>">+
                            <?= e(traduire('common.add_property')) ?></a>
                    <?php endif; ?>
                </nav>
                <span class="workspace-label">
                    <span class="status-dot"></span>
                    <?= e(traduire($role === 'CLIENT' ? 'nav.workspace.personal' : ($role === 'ADMIN' ? 'nav.workspace.admin' : 'nav.workspace.agent'))) ?>
                </span>
            </div>
        <?php endif; ?>
    </header>
    <main class="container" id="main">
        <?php if (!empty($_SESSION['flash'])): ?>
            <?php
            $flash = is_array($_SESSION['flash'])
                ? $_SESSION['flash']
                : ['message' => $_SESSION['flash'], 'type' => 'success'];
            $flashType = $flash['type'] === 'error' ? 'error' : 'success';
            ?>
            <div class="alert alert-<?= e($flashType) ?>" role="<?= $flashType === 'error' ? 'alert' : 'status' ?>">
                <?php if ($flashType === 'success'): ?><span aria-hidden="true">✓</span><?php endif; ?>
                <?= e($flash['message']) ?>
            </div>
            <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>
        <?= $content ?>
    </main>
    <footer class="site-footer">
        <div class="container footer-inner">
            <a class="footer-brand" href="<?= e(base_url()) ?>">location.</a>
            <span><?= e(traduire('brand.footer')) ?></span>
            <span class="footer-right">
                Antananarivo · <?= e(date('Y')) ?>
                <span aria-hidden="true">—</span>
                <?= e(traduire('brand.real_estate')) ?>
            </span>
        </div>
    </footer>
    <div id="erreur-reseau" class="alert alert-error network-error" role="alert" hidden>
        <span>Connexion interrompue. Vérifiez votre réseau. Vos saisies restent sur cette page.</span>
        <button type="button" id="retry-request" class="button button-small">Réessayer</button>
    </div>

</body>

</html>