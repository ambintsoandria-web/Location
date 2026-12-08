<div class="overview-grid">
    <section class="card portfolio-panel">
        <div class="section-heading">
            <div>
                <span class="eyebrow">
                    VOTRE PORTEFEUILLE, EN UN REGARD
                </span>
                <h2>
                    Chaque bien a son histoire.
                </h2>
            </div>
            <a class="text-link" href="<?= e(base_url('/agent/biens')) ?>">
                Voir les biens ↗
            </a>
        </div>
        <div class="portfolio-content">
            <div class="donut-chart">
                <svg viewBox="0 0 180 180" role="img" aria-label="Répartition de vos biens par statut">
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
                        biens en gestion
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
                        Votre premier bien donnera vie à ce graphique.
                    </p>
                <?php endif; ?>
                <p class="chart-caption">
                    Des disponibilités aux locations actives, gardez une vue claire sur votre
                    activité.
                </p>
            </div>
        </div>
    </section>
    <section class="card priorities-panel">
        <span class="eyebrow">
            LE BON GESTE, AU BON MOMENT
        </span>
        <h2>
            Vos prochaines actions
        </h2>
        <a class="priority-row" href="<?= e(base_url('/agent/visites')) ?>">
            <span class="priority-icon">
                ◷
            </span>
            <span>
                <strong>
                    Organiser les visites
                </strong>
                <small>
                    <?= e($pending) ?>
                    demande<?= $pending > 1  ? 's' : '' ?> à confirmer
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
                    Prendre soin des
                    logements
                </strong>
                <small>
                    <?= e($open) ?> <?= $open > 1  ? 'incidents ouverts' : 'incident ouvert' ?>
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
                    Suivre les
                    règlements
                </strong>
                <small>
                    <?= e(money($totalRetard)) ?>
                    en retard
                </small>
            </span>
            <span>
                ↗
            </span>
        </a>
    </section>
</div>
<section class="card payment-evolution-panel" aria-labelledby="payment-evolution-title">
    <div class="section-heading">
        <div>
            <span class="eyebrow">SUIVI DES ENCAISSEMENTS</span>
            <h2 id="payment-evolution-title">Évolution des loyers encaissés</h2>
            <p class="muted">Montants enregistrés mois par mois en <?= e($annee) ?>.</p>
        </div>
        <div class="payment-evolution-actions">
            <form class="payment-period-filter" method="get" action="<?= e(base_url('/agent')) ?>">
                <label for="payment-year">
                    Année
                    <input id="payment-year" name="annee" type="number" min="2000" max="<?= e($anneeCourante) ?>"
                        step="1" value="<?= e($annee) ?>" required>
                </label>
                <button class="button button-small" type="submit">Afficher</button>
            </form>
            <div class="payment-evolution-total">
                <span>Total encaissé</span>
                <strong><?= e(money($totalPaiements)) ?></strong>
            </div>
        </div>
    </div>
    <?php if ($totalPaiements <= 0): ?>
        <div class="empty-state compact">
            <p>Aucun loyer encaissé en <?= e($annee) ?>.</p>
        </div>
    <?php else: ?>
        <div class="payment-chart-scroll">
            <ol class="payment-chart" aria-label="Montant des paiements enregistrés par mois en <?= e($annee) ?>">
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
    <p class="chart-caption">Seuls les règlements marqués payés sont comptés, selon leur date d’enregistrement.</p>
</section>
<section class="workspace-banner">
    <div>
        <span class="eyebrow">
            UNE NOUVELLE ADRESSE, UNE NOUVELLE RENCONTRE
        </span>
        <h2>
            Et si votre prochain locataire
            <br>
            attendait déjà votre annonce ?
        </h2>
        <a class="button button-white" href="<?= e(base_url('/agent/biens/nouveau')) ?>">
            Publier un bien
            <span>
                ↗
            </span>
        </a>
    </div>
    <div class="banner-image" role="img" aria-label="Intérieur lumineux d’un logement">
    </div>
</section>