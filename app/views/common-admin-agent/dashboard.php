<?php $dashboardBase = $isAdmin ? '/admin' : '/agent'; ?>
<div class="dashboard-heading">
    <div>
        <span class="eyebrow">
            <?= e(traduire('dashboard.space')) ?>
            <?= e(traduire(($_SESSION['role'] ?? '') === 'ADMIN' ? 'dashboard.administrator' : 'dashboard.agent')) ?>
        </span>
        <?php if ($section === 'overview'): ?>
            <h1><?= e(traduire('dashboard.greeting', ['name' => $_SESSION['prenom'] ?? ''])) ?><span class="heading-dot">.</span></h1>
        <?php else: ?>
            <h1><?= e($sectionTitle) ?></h1>
        <?php endif; ?>
        <p class="muted">
            <?= e(traduire($isAdmin ? 'dashboard.admin_copy' : 'dashboard.agent_copy')) ?>
        </p>
    </div>
    <span class="workspace-date"><?= e(display_date(date('Y-m-d'))) ?></span>
</div>

<?php
if ($section === 'overview') {
    require __DIR__ . '/overview.php';
} elseif (in_array($section, ['biens', 'visites', 'contrats', 'loyers', 'incidents'], true)) {
    require __DIR__ . '/filters.php';
    require __DIR__ . '/' . $section . '.php';
    require __DIR__ . '/pagination.php';
}
?>
