<?php $dashboardBase = $isAdmin ? '/admin' : '/agent'; ?>
<div class="dashboard-heading">
    <div>
        <span class="eyebrow">
            ESPACE
            <?= ($_SESSION['role'] ?? '') === 'ADMIN' ? 'ADMINISTRATEUR' : 'AGENT' ?>
        </span>
        <?php if ($section === 'overview'): ?>
            <h1>Bonjour, <?= e($_SESSION['prenom'] ?? '') ?><span class="heading-dot">.</span></h1>
        <?php else: ?>
            <h1><?= e($sectionTitle) ?></h1>
        <?php endif; ?>
        <p class="muted">
            <?= $isAdmin ? 'Vue globale des biens et des locations.' : 'Une vue claire sur vos biens et vos locations.' ?>
        </p>
    </div>
    <span class="workspace-date"><?= e(display_date(date('Y-m-d'))) ?></span>
</div>

<?php
if ($section === 'overview') {
    require __DIR__ . '/overview.php';
} elseif ($section === 'incidents') {
    require __DIR__ . '/incidents.php';
} elseif (in_array($section, ['biens', 'visites', 'contrats', 'loyers'], true)) {
    require __DIR__ . '/filters.php';
    require __DIR__ . '/' . $section . '.php';
    require __DIR__ . '/pagination.php';
}
?>
