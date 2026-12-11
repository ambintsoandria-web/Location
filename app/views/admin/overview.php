<div class="overview-grid">
    <section class="card portfolio-panel">
        <div class="section-heading">
            <div>
                <span class="eyebrow">
                    <?= e(traduire('dashboard.your_portfolio')) ?>
                </span>
                <h2>
                    <?= e(traduire('dashboard.each_property')) ?>
                </h2>
            </div>
            <a class="text-link" href="<?= e(base_url('/agent/biens')) ?>">
                <?= e(traduire('dashboard.see_properties')) ?>
            </a>
        </div>
        <div class="portfolio-content">
            <div class="donut-chart">
                <svg viewBox="0 0 180 180" role="img" aria-label="<?= e(traduire('dashboard.my_properties_chart')) ?>">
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
                    <span>
                        <?= e(traduire('dashboard.managed_properties')) ?>
                    </span>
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
                        <?= e(traduire('dashboard.first_property')) ?>
                    </p>
                <?php endif; ?>
                <p class="chart-caption">
                    <?= e(traduire('dashboard.activity_chart')) ?>
                </p>
            </div>
        </div>
    </section>
    <section class="card priorities-panel">
        <span class="eyebrow">
            <?= e(traduire('dashboard.right_action')) ?>
        </span>
        <h2>
            <?= e(traduire('dashboard.next_actions')) ?>
        </h2>
        <a class="priority-row" href="<?= e(base_url('/agent/visites')) ?>">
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
        <a class="priority-row" href="<?= e(base_url('/agent/incidents')) ?>">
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
        <a class="priority-row" href="<?= e(base_url('/agent/loyers')) ?>">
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
    </section>
</div>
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