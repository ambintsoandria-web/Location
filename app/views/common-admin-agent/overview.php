<?php if ($section === 'overview'): ?>
    <div class="stats-grid">
        <div class="card stat-card">
            <span class="stat-label"><?= $isAdmin ? 'Biens au total' : 'Biens en gestion' ?></span>
            <strong><?= e(count($biens)) ?></strong>
            <small><?= $isAdmin ? 'Y compris les biens archivés' : 'Votre portefeuille immobilier' ?></small>
            <span class="stat-icon" aria-hidden="true">⌂</span>
        </div>
        <div class="card stat-card">
            <span class="stat-label">
                <?= 'Visites du jour' ?>
            </span>
            <strong>
                <?= $totalVisiteJour ?>
            </strong>
            <small>
                <?= 'Toutes les visites du jour' ?>
            </small>
            <span class="stat-icon" aria-hidden="true">⌂</span>
        </div>

        <div class="card stat-card">
            <span class="stat-label">Visites à confirmer</span>
            <strong><?= e($pending) ?></strong>
            <small>De nouvelles rencontres</small>
            <span class="stat-icon amber" aria-hidden="true">◷</span>
        </div>
        <?php if ($isAdmin): ?>
            <div class="card stat-card">
                <span class="stat-label">Contrats</span>
                <strong><?= e(count($contrats)) ?></strong>
                <small>Tous les portefeuilles</small>
                <span class="stat-icon purple" aria-hidden="true">▤</span>
            </div>
        <?php else: ?>
            <div class="card stat-card">
                <span class="stat-label">Incidents ouverts</span>
                <strong><?= e($open) ?></strong>
                <small>Votre attention est attendue</small>
                <span class="stat-icon purple" aria-hidden="true">!</span>
            </div>
        <?php endif; ?>
        <div class="card stat-card">
            <span class="stat-label">Loyers en retard</span>
            <strong class="stat-money"><?= e(money($totalRetard)) ?></strong>
            <small>Montant restant à régulariser</small>
            <span class="stat-icon red" aria-hidden="true">↗</span>
        </div>
    </div>
    <?php require __DIR__ . '/overview-content.php'; ?>
<?php endif; ?>