<div class="dashboard-heading">
    <div>
        <span class="eyebrow">
            <?= e(traduire('client.workspace')) ?>
        </span>
        <?php if ($section === 'overview'): ?>
            <h1><?= e(traduire('dashboard.greeting', ['name' => $_SESSION['prenom'] ?? ''])) ?><span class="heading-dot">.</span></h1>
        <?php else: ?>
            <h1><?= e($sectionTitle) ?></h1>
        <?php endif; ?>
        <p class="muted">
            <?= e(traduire('client.copy')) ?>
        </p>
    </div>
    <a class="button button-light" href="<?= e(base_url('/biens')) ?>">
        <?= e(traduire('client.explore')) ?>
    </a>
</div>
<?php if ($section === 'overview'): ?>
<div class="stats-grid client-stats">
    <div class="card stat-card">
        <span class="stat-label">
            <?= e(traduire('client.visits')) ?>
        </span>
        <strong>
            <?= e(count($visites)) ?>
        </strong>
        <small>
            <?= e(traduire('client.viewing_relationship')) ?>
        </small>
        <span class="stat-icon" aria-hidden="true">
            ◷
        </span>
    </div>
    <div class="card stat-card">
        <span class="stat-label">
            <?= e(traduire('client.my_contract')) ?>
        </span>
        <strong>
            <?= e(traduire($active->id ? 'status.ACTIF' : 'client.upcoming')) ?>
        </strong>
        <small>
            <?= $active->id ? e($active->numero_bail) : e(traduire('client.next_chapter')) ?>
        </small>
        <span class="stat-icon purple" aria-hidden="true">
            ⌂
        </span>
    </div>
    <div class="card stat-card">
        <span class="stat-label">
            <?= e(traduire('client.rent_to_pay')) ?>
        </span>
        <strong class="stat-money">
            <?= e(money($totalDu)) ?>
        </strong>
        <small>
            <?= e(traduire('client.unpaid_total')) ?>
        </small>
        <span class="stat-icon amber" aria-hidden="true">
            ↗
        </span>
    </div>
</div>

<?php endif; ?>
<?php if (in_array($section, ['overview', 'logement'], true)): ?>
<section class="card home-contract" id="logement">
    <?php if ($active->id): ?>
        <div class="home-contract-intro">
            <span class="eyebrow">
                <?= e(traduire('client.home')) ?>
            </span>
            <h2>
                <?= e($activeBien->titre) ?>
            </h2>
            <p>
                <?= e($activeBien->adresse) ?>
                ·
                <?= e($activeBien->quartier) ?>
            </p>
            <span class="badge actif">
                <?= e(traduire('client.active_lease')) ?>
            </span>
        </div>
        <div class="contract-details">
            <div>
                <span>
                    <?= e(traduire('client.lease_number')) ?>
                </span>
                <strong>
                    <?= e($active->numero_bail) ?>
                </strong>
            </div>
            <div>
                <span>
                    <?= e(traduire('client.since')) ?>
                </span>
                <strong>
                    <?= e(display_date($active->date_debut)) ?>
                </strong>
            </div>
            <div>
                <span>
                    <?= e(traduire('client.monthly_rent')) ?>
                </span>
                <strong>
                    <?= e(money($active->loyer_fixe)) ?>
                </strong>
            </div>
            <div>
                <span>
                    <?= e(traduire('client.monthly_due')) ?>
                </span>
                <strong>
                    <?= e(traduire('client.day_of_month', ['day' => $active->jour_echeance])) ?>
                </strong>
            </div>
            <div>
                <span>
                    <?= e(traduire('client.deposit_paid')) ?>
                </span>
                <strong>
                    <?= e(money($active->caution_versee)) ?>
                </strong>
            </div>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <span class="eyebrow">
                <?= e(traduire('client.new_start')) ?>
            </span>
            <h2>
                <?= e(traduire('client.future_home')) ?>
            </h2>
            <p>
                <?= e(traduire('client.future_home_copy')) ?>
            </p>
            <a class="button" href="<?= e(base_url('/biens')) ?>">
                <?= e(traduire('client.discover_properties')) ?>
            </a>
        </div>
    <?php endif; ?>
</section>
<?php endif; ?>
<?php if (in_array($section, ['visites'], true)): ?>
<section class="card table-section" id="visites">
    <div class="section-heading">
        <div>
            <h2>
                <?= e(traduire('client.visits')) ?>
            </h2>
            <p class="muted">
                <?= e(traduire('client.viewing_intro')) ?>
            </p>
        </div>
    </div>
    <?php if (empty($visites)): ?>
        <div class="empty-state compact">
            <p>
                <?= e(traduire('client.no_viewings')) ?>
            </p>
        </div>
    <?php else: ?>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>
                            <?= e(traduire('client.property')) ?>
                        </th>
                        <th>
                            <?= e(traduire('client.desired_date')) ?>
                        </th>
                        <th>
                            <?= e(traduire('client.my_message')) ?>
                        </th>
                        <th>
                            Statut
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($visites as $visite): ?>
                        
                        <tr>
                            <td>
                                <a href="<?= e(base_url('/client/visites/' . $visite->id)) ?>">
                                    <strong><?= e($visite->bien_titre) ?></strong>
                                </a>
                                <small>
                                    <?= e($visite->bien_quartier) ?>
                                </small>
                            </td>
                            <td>
                                <?= e(display_date($visite->date_visite, true)) ?>
                            </td>
                            <td class="message-cell">
                                <?= e($visite->message_client ?: traduire('common.none')) ?>
                            </td>
                            <td>
                                <span class="badge <?= e(strtolower($visite->statut)) ?>">
                                    <?= e(status_label($visite->statut)) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php endif; ?>
<?php if (in_array($section, ['loyers'], true)): ?>
<section class="card table-section" id="loyers">
    <div class="section-heading">
        <div>
            <h2>
                <?= e(traduire('nav.my_rents')) ?>
            </h2>
            <p class="muted">
                <?= e(traduire('client.rent_intro')) ?>
            </p>
        </div>
        <span class="result-count">
            <?= e(money($totalDu)) ?>
            <?= e(traduire('client.to_pay')) ?>
        </span>
    </div>
    <?php if (empty($loyers)): ?>
        <div class="empty-state compact">
            <p>
                <?= e(traduire('client.rent_empty')) ?>
            </p>
        </div>
    <?php else: ?>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>
                            <?= e(traduire('client.month_property')) ?>
                        </th>
                        <th>
                            <?= e(traduire('client.amount')) ?>
                        </th>
                        <th>
                            <?= e(traduire('client.due_date')) ?>
                        </th>
                        <th>
                            <?= e(traduire('client.status')) ?>
                        </th>
                        <th>
                            <?= e(traduire('client.payment')) ?>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($loyers as $loyer): ?>
                        
                        <tr>
                            <td>
                                <strong>
                                    <?= e(display_month($loyer->mois_concerne)) ?>
                                </strong>
                                <small>
                                    <?= e($loyer->bien_titre) ?>
                                </small>
                            </td>
                            <td class="nowrap">
                                <?= e(money($loyer->montant)) ?>
                            </td>
                            <td>
                                <?= e(display_date($loyer->date_echeance)) ?>
                            </td>
                            <td>
                                <span class="badge <?= e(strtolower($loyer->statut)) ?>">
                                    <?= e(status_label($loyer->statut)) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($loyer->statut !== 'PAYE'): ?>
                                    <form class="payment-form" method="post" action="<?= e(base_url('/client/loyers/' . $loyer->id . '/payer')) ?>">
                                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                        <label class="sr-only" for="mode-<?= e($loyer->id) ?>">
                                            <?= e(traduire('client.payment_method')) ?>
                                        </label>
                                        <select id="mode-<?= e($loyer->id) ?>" name="mode_paiement" required>
                                            <option value="">
                                                <?= e(traduire('client.payment_method')) ?>
                                            </option>
                                            <option value="MOBILE_MONEY">
                                                <?= e(traduire('client.mobile_money')) ?>
                                            </option>
                                            <option value="VIREMENT">
                                                <?= e(traduire('client.bank_transfer')) ?>
                                            </option>
                                            <option value="ESPECES">
                                                <?= e(traduire('client.cash')) ?>
                                            </option>
                                            <option value="CHEQUE">
                                                <?= e(traduire('client.cheque')) ?>
                                            </option>
                                        </select>
                                        <button class="button button-small" type="submit">
                                            <?= e(traduire('client.pay')) ?>
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <?= e(display_date($loyer->date_paiement)) ?>
                                    <small>
                                        <?= e(status_label($loyer->mode_paiement)) ?>
                                    </small>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php endif; ?>
<?php if (in_array($section, ['incidents'], true)): ?>
<section class="card table-section" id="incidents">
    <div class="section-heading">
        <div>
            <h2>
                <?= e(traduire('client.incidents')) ?>
            </h2>
            <p class="muted">
                <?= e(traduire('client.incident_intro')) ?>
            </p>
        </div>
        <?php if ($active->id): ?>
            <a class="text-link" href="#signaler">
                <?= e(traduire('client.report_incident')) ?>
            </a>
        <?php endif; ?>
    </div>
    <?php if (empty($incidents)): ?>
        <div class="empty-state compact">
            <p>
                <?= e(traduire('client.no_incidents')) ?>
            </p>
        </div>
    <?php else: ?>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>
                            <?= e(traduire('client.report')) ?>
                        </th>
                        <th>
                            <?= e(traduire('client.priority')) ?>
                        </th>
                        <th>
                            <?= e(traduire('client.status')) ?>
                        </th>
                        <th>
                            <?= e(traduire('client.agent_response')) ?>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($incidents as $incident): ?>
                        
                        <tr>
                            <td class="message-cell">
                                <strong>
                                    <?= e($incident->titre) ?>
                                </strong>
                                <p class="preserve-lines">
                                    <?= e($incident->description) ?>
                                </p>
                                <small>
                                    <?= e($incident->bien_titre) ?>
                                    ·
                                    <?= e(display_date($incident->created_at)) ?>
                                </small>
                            </td>
                            <td>
                                <span class="badge <?= e(strtolower($incident->priorite)) ?>">
                                    <?= e(status_label($incident->priorite)) ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge <?= e(strtolower($incident->statut)) ?>">
                                    <?= e(status_label($incident->statut)) ?>
                                </span>
                            </td>
                            <td class="message-cell">
                                <p class="preserve-lines">
                                    <?= e($incident->commentaire_resolution ?: traduire('client.report_sent')) ?>
                                </p>
                                <?php if ($incident->resolved_at): ?>
                                    <small>
                                        <?= e(traduire('client.resolved_on', ['date' => display_date($incident->resolved_at)])) ?>
                                    </small>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php endif; ?>
<?php if ($active->id): ?>
    <?php if (in_array($section, ['incidents'], true)): ?>
<section class="card form-section" id="signaler">
        <div class="section-heading">
            <div>
                <span class="eyebrow">
                    <?= e(traduire('client.listening')) ?>
                </span>
                <h2>
                    <?= e(traduire('client.report_title')) ?>
                </h2>
                <p class="muted">
                    <?= e(traduire('client.report_copy')) ?>
                </p>
            </div>
        </div>
        <form method="post" action="<?= e(base_url('/client/incidents')) ?>" class="form-stack">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="contrat_id" value="<?= e($active->id) ?>">
            <div class="form-grid">
                <label for="incident_titre">
                    <?= e(traduire('client.title')) ?>
                    <input id="incident_titre" name="titre" required placeholder="<?= e(traduire('client.title_placeholder')) ?>">
                </label>
                <label for="priorite">
                    <?= e(traduire('client.priority')) ?>
                    <select id="priorite" name="priorite">
                        <option value="BASSE">
                            <?= e(traduire('status.BASSE')) ?>
                        </option>
                        <option value="NORMALE" selected>
                            <?= e(traduire('status.NORMALE')) ?>
                        </option>
                        <option value="URGENTE">
                            <?= e(traduire('status.URGENTE')) ?>
                        </option>
                    </select>
                </label>
                <label class="full-width" for="incident_description">
                    <?= e(traduire('client.description')) ?>
                    <textarea id="incident_description" name="description" rows="4" required placeholder="<?= e(traduire('client.description_placeholder')) ?>"></textarea>
                </label>
            </div>
            <div class="form-actions">
                <button class="button" type="submit">
                    <?= e(traduire('client.send_report')) ?>
                </button>
            </div>
        </form>
    </section>
<?php endif; ?>
<?php endif; ?>
