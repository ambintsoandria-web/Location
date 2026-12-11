<div class="overview-grid">
    <section class="card portfolio-panel">
        <div class="section-heading">
            <div>
                <span class="eyebrow">
                    <?= e(traduire($isAdmin ? 'dashboard.global_portfolio' : 'dashboard.your_portfolio')) ?>
                </span>
                <h2>
                    <?= e(traduire($isAdmin ? 'dashboard.all_statuses' : 'dashboard.each_property')) ?>
                </h2>
            </div>
            <a class="text-link" href="<?= e(base_url($dashboardBase . '/biens')) ?>">
                <?= e(traduire($isAdmin ? 'dashboard.see_all_properties' : 'dashboard.see_properties')) ?>
            </a>
        </div>
        <div class="portfolio-content">
            <div class="donut-chart">
                <svg viewBox="0 0 180 180" role="img" aria-label="<?= e(traduire($isAdmin ? 'dashboard.all_properties_chart' : 'dashboard.my_properties_chart')) ?>">
                    <circle class="donut-track" cx="90" cy="90" r="66" pathLength="100" />
                    <?php $offset = 0; ?>
                    <?php foreach ($repartition as $stat): ?>
                        <?php $part = count($biens) ? $stat->total / count($biens) * 100 : 0; ?>
                        <circle class="donut-segment chart-<?= e(strtolower($stat->statut)) ?>" cx="90" cy="90" r="66"
                            pathLength="100" stroke-dasharray="<?= e($part) ?> 100"
                            stroke-dashoffset="<?= e(-$offset) ?>" />
                        <?php $offset += $part; ?>
                    <?php endforeach; ?>
                </svg>
                <div class="donut-center">
                    <strong>
                        <?= e(count($biens)) ?>
                    </strong>
                    <span><?= e(traduire($isAdmin ? 'dashboard.total_properties' : 'dashboard.managed_properties')) ?></span>
                </div>
            </div>
            <div class="chart-legend">
                <?php foreach ($repartition as $stat): ?>
                    <div>
                        <span class="legend-dot chart-<?= e(strtolower($stat->statut)) ?>">
                        </span>
                        <span>
                            <?= e(status_label($stat->statut)) ?>
                        </span>
                        <strong>
                            <?= e($stat->total) ?>
                        </strong>
                    </div>
                <?php endforeach; ?>
                <?php if (!$biens): ?>
                    <p class="muted">
                        <?= e(traduire($isAdmin ? 'dashboard.no_properties' : 'dashboard.first_property')) ?>
                    </p>
                <?php endif; ?>
                <p class="chart-caption">
                    <?= e(traduire($isAdmin ? 'dashboard.all_agents_properties' : 'dashboard.activity_chart')) ?>
                </p>
            </div>
        </div>
    </section>
    <section class="card priorities-panel">
        <?php if ($isAdmin): ?>
            <span class="eyebrow"><?= e(traduire('dashboard.global_indicators')) ?></span>
            <h2><?= e(traduire('dashboard.overview')) ?></h2>
            <a class="priority-row" href="<?= e(base_url($dashboardBase . '/visites')) ?>">
                <span class="priority-icon">◷</span>
                <span>
                    <strong><?= e(traduire('dashboard.visits_to_confirm')) ?></strong>
                    <small><?= e(traduire('dashboard.pending_requests', ['count' => $pending])) ?></small>
                </span>
                <span>↗</span>
            </a>
            <a class="priority-row" href="<?= e(base_url($dashboardBase . '/contrats')) ?>">
                <span class="priority-icon purple">▤</span>
                <span>
                    <strong><?= e(traduire('dashboard.contracts')) ?></strong>
                    <small><?= e(traduire('dashboard.contracts_all_agents', ['count' => count($contrats)])) ?></small>
                </span>
                <span>↗</span>
            </a>
            <a class="priority-row" href="<?= e(base_url($dashboardBase . '/loyers')) ?>">
                <span class="priority-icon purple">↗</span>
                <span>
                    <strong><?= e(traduire('dashboard.overdue_rent')) ?></strong>
                    <small><?= e(traduire('dashboard.to_regularize', ['amount' => money($totalRetard)])) ?></small>
                </span>
                <span>↗</span>
            </a>
        <?php else: ?>
            <span class="eyebrow">
                <?= e(traduire('dashboard.right_action')) ?>
            </span>
            <h2>
                <?= e(traduire('dashboard.next_actions')) ?>
            </h2>
            <a class="priority-row" href="<?= e(base_url($dashboardBase . '/visites')) ?>">
                <span class="priority-icon">
                    ◷
                </span>
                <span>
                    <strong>
                        <?= e(traduire('dashboard.organize_visits')) ?>
                    </strong>
                    <small>
                        <?= e(traduire('dashboard.requests_to_confirm', ['count' => $pending])) ?>
                    </small>
                </span>
                <span>
                    ↗
                </span>
            </a>
            <a class="priority-row" href="<?= e(base_url($dashboardBase . '/incidents')) ?>">
                <span class="priority-icon amber">
                    !
                </span>
                <span>
                    <strong>
                        <?= e(traduire('dashboard.take_care_homes')) ?>
                    </strong>
                    <small>
                        <?= e(traduire('dashboard.incidents_open', ['count' => $open])) ?>
                    </small>
                </span>
                <span>
                    ↗
                </span>
            </a>
            <a class="priority-row" href="<?= e(base_url($dashboardBase . '/loyers')) ?>">
                <span class="priority-icon purple">
                    ↗
                </span>
                <span>
                    <strong>
                        <?= e(traduire('dashboard.track_payments')) ?>
                    </strong>
                    <small>
                        <?= e(traduire('dashboard.amount_overdue', ['amount' => money($totalRetard)])) ?>
                    </small>
                </span>
                <span>
                    ↗
                </span>
            </a>
        <?php endif; ?>
    </section>
</div>
<section class="card payment-evolution-panel" aria-labelledby="payment-evolution-title">
    <div class="section-heading">
        <div>
            <span class="eyebrow"><?= e(traduire($isAdmin ? 'dashboard.global_collections' : 'dashboard.collections')) ?></span>
            <h2 id="payment-evolution-title"><?= e(traduire($isAdmin ? 'dashboard.rent_evolution_all' : 'dashboard.rent_evolution')) ?></h2>
            <p class="muted"><?= e(traduire('dashboard.monthly_amounts', ['year' => $annee])) ?><?= $isAdmin ? ', ' . e(traduire('dashboard.all_portfolios')) . '.' : '.' ?></p>
        </div>
        <div class="payment-evolution-actions">
            <form class="payment-period-filter" method="get" action="<?= e(base_url($dashboardBase)) ?>">
                <label for="payment-year">
                    <?= e(traduire('dashboard.year')) ?>
                    <input id="payment-year" name="annee" type="number" min="2000" max="<?= e($anneeCourante) ?>"
                        step="1" value="<?= e($annee) ?>" required>
                </label>
                <button class="button button-small" type="submit"><?= e(traduire('dashboard.show')) ?></button>
            </form>
            <div class="payment-evolution-total">
                <span><?= e(traduire('dashboard.total_collected')) ?></span>
                <strong><?= e(money($totalPaiements)) ?></strong>
            </div>
        </div>
    </div>
    <?php if ($totalPaiements <= 0): ?>
        <div class="empty-state compact">
            <p><?= e(traduire('dashboard.no_rent_collected', ['year' => $annee])) ?></p>
        </div>
    <?php else: ?>
        <div class="payment-chart-scroll">
            <ol class="payment-chart" aria-label="<?= e(traduire('dashboard.payments_by_month', ['year' => $annee])) ?>">
                <?php foreach ($evolutionPaiements as $mois): ?>
                    <li class="payment-chart-column">
                        <span class="payment-chart-amount"><?= e(money($mois->total)) ?></span>
                        <span class="payment-chart-track" aria-hidden="true">
                            <span class="payment-chart-bar" style="height: <?= e($mois->height) ?>%"></span>
                        </span>
                        <span class="payment-chart-label"><?= e($mois->label) ?></span>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    <?php endif; ?>
    <p class="chart-caption"><?= $isAdmin ? e(traduire('dashboard.all_portfolios')) . '. ' : '' ?><?= e(traduire('dashboard.paid_payments_note')) ?></p>
</section>
<?php if (!$isAdmin): ?>
    <section class="workspace-banner">
        <div>
            <span class="eyebrow">
                <?= e(traduire('dashboard.new_address')) ?>
            </span>
            <h2>
                <?= e(traduire('dashboard.next_tenant')) ?>
            </h2>
            <a class="button button-white" href="<?= e(base_url('/agent/biens/nouveau')) ?>">
                <?= e(traduire('dashboard.publish_property')) ?>
                <span>
                    ↗
                </span>
            </a>
        </div>
        <div class="banner-image" role="img" aria-label="<?= e(traduire('dashboard.next_tenant')) ?>">
        </div>
    </section>
<?php endif; ?>
