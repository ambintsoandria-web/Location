<?php if ($section === 'overview'): ?>
    <div class="stats-grid">
        <a href="/<?= $isAdmin ? 'admin' : 'agent' ?>/biens">
            <div class="card stat-card">
                <span class="stat-label"><?= e(traduire($isAdmin ? 'dashboard.total_properties' : 'dashboard.managed_properties')) ?></span>
                <strong><?= e(count($biens)) ?></strong>
                <small><?= e(traduire($isAdmin ? 'dashboard.archived_included' : 'dashboard.portfolio')) ?></small>
                <span class="stat-icon" aria-hidden="true">⌂</span>
            </div>
        </a>
        <a href="/<?= $isAdmin ? 'admin' : 'agent' ?>/visites?date=2026-12-11">
            <div class="card stat-card">
                <span class="stat-label">
                    <?= e(traduire('dashboard.today_visits')) ?>
                </span>
                <strong>
                    <?= $totalVisiteJour ?>
                </strong>
                <small>
                    <?= e(traduire('dashboard.all_today_visits')) ?>
                </small>
                <span class="stat-icon" aria-hidden="true">⌂</span>
            </div>
        </a>

        <a href="/<?= $isAdmin ? 'admin' : 'agent' ?>/visites?statut=EN_ATTENTE">
            <div class="card stat-card">
                <span class="stat-label"><?= e(traduire('dashboard.visits_to_confirm')) ?></span>
                <strong><?= e($pending) ?></strong>
                <small><?= e(traduire('dashboard.new_meetings')) ?></small>
                <span class="stat-icon amber" aria-hidden="true">◷</span>
            </div>
        </a>
        <?php if ($isAdmin): ?>
            <a href="/<?= $isAdmin ? 'admin' : 'agent' ?>/contrats">
                <div class="card stat-card">
                    <span class="stat-label"><?= e(traduire('dashboard.contracts')) ?></span>
                    <strong><?= e(count($contrats)) ?></strong>
                    <small><?= e(traduire('dashboard.all_portfolios')) ?></small>
                    <span class="stat-icon purple" aria-hidden="true">▤</span>
                </div>
            </a>
        <?php else: ?>
            <a href="/<?= $isAdmin ? 'admin' : 'agent' ?>/incidents?statut=OUVERT">
                <div class="card stat-card">
                    <span class="stat-label"><?= e(traduire('dashboard.open_incidents')) ?></span>
                    <strong><?= e($open) ?></strong>
                    <small><?= e(traduire('dashboard.attention_required')) ?></small>
                    <span class="stat-icon purple" aria-hidden="true">!</span>
                </div>
            </a>
        <?php endif; ?>
        <a href="/<?= $isAdmin ? 'admin' : 'agent' ?>/loyers?statut=EN_RETARD">
            <div class="card stat-card">
                <span class="stat-label"><?= e(traduire('dashboard.overdue_rent')) ?></span>
                <strong class="stat-money"><?= e(money($totalRetard)) ?></strong>
                <small><?= e(traduire('dashboard.amount_to_regularize')) ?></small>
                <span class="stat-icon red" aria-hidden="true">↗</span>
            </div>
        </a>
    </div>
    <?php require __DIR__ . '/overview-content.php'; ?>
<?php endif; ?>
