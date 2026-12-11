<div class="dashboard-heading">
    <div>
        <span class="eyebrow">
            <?= e(traduire('dashboard.space')) ?>
            <?= e(traduire('dashboard.administrator')) ?>
        </span>
        <?php if ($section === 'overview'): ?>
            <h1><?= e(traduire('dashboard.greeting', ['name' => $_SESSION['prenom'] ?? ''])) ?><span class="heading-dot">.</span></h1>
        <?php else: ?>
            <h1><?= e($sectionTitle) ?></h1>
        <?php endif; ?>
        <p class="muted">
            <?= e(traduire('dashboard.agent_copy')) ?>
        </p>
    </div>
    <span class="workspace-date"><?= e(display_date(date('Y-m-d'))) ?></span>
</div>
<?php if ($section === 'overview'): ?>
    <div class="stats-grid">
        <div class="card stat-card">
            <span class="stat-label">
                <?= e(traduire('dashboard.managed_properties')) ?>
            </span>
            <strong>
                <?= e(count($biens)) ?>
            </strong>
            <small>
                <?= e(traduire('dashboard.portfolio')) ?>
            </small>
            <span class="stat-icon" aria-hidden="true">
                ⌂
            </span>
        </div>
        <div class="card stat-card">
            <span class="stat-label">
                <?= e(traduire('dashboard.visits_to_confirm')) ?>
            </span>
            <strong>
                <?= e(count($visites)) ?>
            </strong>
            <small>
                <?= e(traduire('dashboard.new_meetings')) ?>
            </small>
            <span class="stat-icon amber" aria-hidden="true">
                ◷
            </span>
        </div>
        <div class="card stat-card">
            <span class="stat-label">
                <?= e(traduire('dashboard.open_incidents')) ?>
            </span>
            <strong>
                <?= e(count($incidents)) ?>
            </strong>
            <small>
                <?= e(traduire('dashboard.attention_required')) ?>
            </small>
            <span class="stat-icon purple" aria-hidden="true">
                !
            </span>
        </div>
        <div class="card stat-card">
            <span class="stat-label">
                <?= e(traduire('dashboard.overdue_rent')) ?>
            </span>
            <strong class="stat-money">
                <?= e(money($totalRetard)) ?>
            </strong>
            <small>
                <?= e(traduire('dashboard.amount_to_regularize')) ?>
            </small>
            <span class="stat-icon red" aria-hidden="true">
                ↗
            </span>
        </div>
    </div>

<?php endif; ?>
<?php if ($section === 'overview'): ?>
    <?php require __DIR__ . '/overview.php'; ?>
<?php endif; ?>
<?php if (in_array($section, ['biens'], true)): ?>
    <section class="card table-section" id="biens">
        <div class="section-heading">
            <div>
                <h2>
                    <?= e(traduire('properties.mine')) ?>
                </h2>
                <p class="muted">
                    <?= e(traduire('properties.agent_copy')) ?>
                </p>
            </div>
            <a class="text-link" href="<?= e(base_url('/agent/biens/nouveau')) ?>">
                <?= e(traduire('properties.add')) ?>
            </a>
        </div>
        <?php if (empty($biens)): ?>
            <div class="empty-state">
                <h3>
                    <?= e(traduire('properties.none_agent')) ?>
                </h3>
                <p>
                    <?= e(traduire('properties.first_copy')) ?>
                </p>
                <a class="button" href="<?= e(base_url('/agent/biens/nouveau')) ?>">
                    <?= e(traduire('properties.add_first')) ?>
                </a>
            </div>
        <?php else: ?>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>
                                <?= e(traduire('properties.property')) ?>
                            </th>
                            <th>
                                <?= e(traduire('properties.type_area')) ?>
                            </th>
                            <th>
                                <?= e(traduire('properties.monthly_rent')) ?>
                            </th>
                            <th>
                                <?= e(traduire('properties.status')) ?>
                            </th>
                            <th>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($biens as $bien): ?>
                            <tr>
                                <td>
                                    <strong>
                                        <?= e($bien->titre) ?>
                                    </strong>
                                    <small>
                                        <?= e($bien->quartier) ?>
                                        ·
                                        <?= e($bien->reference) ?>
                                    </small>
                                </td>
                                <td>
                                    <?= e(status_label($bien->type_bien)) ?>
                                    <small>
                                        <?= e($bien->surface_m2) ?>
                                        m² ·
                                        <?= e($bien->nb_pieces) ?>
                                        <?= e(traduire('common.rooms')) ?>
                                    </small>
                                </td>
                                <td class="nowrap">
                                    <?= e(money($bien->loyer_mensuel)) ?>
                                </td>
                                <td>
                                    <span class="badge <?= e(strtolower($bien->statut)) ?>">
                                        <?= e(status_label($bien->statut)) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <a class="text-link" href="<?= e(base_url('/biens/' . $bien->id)) ?>"><?= e(traduire('properties.view')) ?></a>
                                        <a class="text-link"
                                            href="<?= e(base_url('/agent/biens/' . $bien->id . '/modifier')) ?>"><?= e(traduire('properties.edit')) ?></a>
                                        <?php if ($bien->statut != 'LOUE'): ?>
                                            <a class="text-link archive-link"
                                                href="<?= e(base_url('/agent/biens/' . $bien->id . '/supprimer')) ?>"><?= e(traduire('properties.archive')) ?></a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>
<?php if (in_array($section, ['visites'], true)): ?>
    <section class="card table-section" id="visites">
        <div class="section-heading">
            <div>
                <h2>
                    <?= e(traduire('visits.requests')) ?>
                </h2>
                <p class="muted">
                    <?= e(traduire('visits.agent_copy')) ?>
                </p>
            </div>
            <span class="result-count">
                <?= e(traduire('visits.count', ['count' => count($visites)])) ?>
            </span>
        </div>
        <?php if (empty($visites)): ?>
            <div class="empty-state compact">
                <p>
                    <?= e(traduire('visits.none_agent')) ?>
                </p>
            </div>
        <?php else: ?>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>
                                <?= e(traduire('visits.property_client')) ?>
                            </th>
                            <th>
                                <?= e(traduire('visits.desired_slot')) ?>
                            </th>
                            <th>
                                <?= e(traduire('visits.message')) ?>
                            </th>
                            <th>
                                <?= e(traduire('common.status')) ?>
                            </th>
                            <th>
                                <?= e(traduire('visits.action')) ?>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($visites as $visite): ?>

                            <tr>
                                <td>
                                    <strong>
                                        <?= e($visite->bien_titre) ?>
                                    </strong>
                                    <small>
                                        <?= e($visite->client_prenom . ' ' . $visite->client_nom) ?>
                                    </small>
                                    <small>
                                        <?= e($visite->client_email) ?>
                                    </small>
                                </td>
                                <td class="nowrap">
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
                                <td>
                                    <?php if ($visite->bien_statut === 'DISPONIBLE' && $visite->statut === 'EN_ATTENTE'): ?>
                                        <form method="post" action="<?= e(base_url('/agent/visites/' . $visite->id . '/confirmer')) ?>">
                                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                            <button class="button button-small" type="submit">
                                                <?= e(traduire('visits.confirm')) ?>
                                            </button>
                                        </form>
                                    <?php elseif ($visite->bien_statut === 'DISPONIBLE' && $visite->statut === 'CONFIRMEE'): ?>
                                        <a class="button button-small button-light"
                                            href="<?= e(base_url('/agent/visites/' . $visite->id . '/contrat')) ?>">
                                            <?= e(traduire('visits.create_lease')) ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="muted">
                                            —
                                        </span>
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
<?php if (in_array($section, ['contrats'], true)): ?>
    <section class="card table-section" id="contrats">
        <div class="section-heading">
            <div>
                <h2>
                    <?= e(traduire('contracts.rental')) ?>
                </h2>
                <p class="muted">
                    <?= e(traduire('contracts.agent_copy')) ?>
                </p>
            </div>
        </div>
        <?php if (empty($contrats)): ?>
            <div class="empty-state compact">
                <p>
                    <?= e(traduire('contracts.none_agent')) ?>
                </p>
            </div>
        <?php else: ?>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>
                                <?= e(traduire('contracts.lease_property')) ?>
                            </th>
                            <th>
                                <?= e(traduire('contracts.tenant')) ?>
                            </th>
                            <th>
                                <?= e(traduire('contracts.start')) ?>
                            </th>
                            <th>
                                <?= e(traduire('contracts.rent_due')) ?>
                            </th>
                            <th>
                                <?= e(traduire('contracts.deposit')) ?>
                            </th>
                            <th>
                                <?= e(traduire('common.status')) ?>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($contrats as $contrat): ?>

                            <tr>
                                <td>
                                    <strong>
                                        <?= e($contrat->numero_bail) ?>
                                    </strong>
                                    <small>
                                        <?= e($contrat->bien_titre) ?>
                                    </small>
                                </td>
                                <td>
                                    <?= e($contrat->client_prenom . ' ' . $contrat->client_nom) ?>
                                </td>
                                <td>
                                    <?= e(display_date($contrat->date_debut)) ?>
                                </td>
                                <td class="nowrap">
                                    <?= e(money($contrat->loyer_fixe)) ?>
                                    <small>
                                        <?= e(traduire('contracts.due_day', ['day' => $contrat->jour_echeance])) ?>
                                    </small>
                                </td>
                                <td class="nowrap">
                                    <?= e(money($contrat->caution_versee)) ?>
                                </td>
                                <td>
                                    <span class="badge <?= e(strtolower($contrat->statut)) ?>">
                                        <?= e(status_label($contrat->statut)) ?>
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
                    <?= e(traduire('rents.tracking')) ?>
                </h2>
                <p class="muted">
                    <?= e(traduire('rents.agent_copy')) ?>
                </p>
            </div>
            <span class="badge en_retard">
                <?= e(money($totalRetard)) ?>
                <?= e(money($totalRetard)) ?> <?= e(traduire('status.EN_RETARD')) ?>
            </span>
        </div>
        <?php if (empty($loyers)): ?>
            <div class="empty-state compact">
                <p>
                    <?= e(traduire('rents.none')) ?>
                </p>
            </div>
        <?php else: ?>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>
                                <?= e(traduire('rents.property_tenant')) ?>
                            </th>
                            <th>
                                <?= e(traduire('rents.month')) ?>
                            </th>
                            <th>
                                <?= e(traduire('rents.amount')) ?>
                            </th>
                            <th>
                                <?= e(traduire('rents.due_date')) ?>
                            </th>
                            <th>
                                <?= e(traduire('rents.payment')) ?>
                            </th>
                            <th>
                                <?= e(traduire('common.status')) ?>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($loyers as $loyer): ?>

                            <tr>
                                <td>
                                    <strong>
                                        <?= e($loyer->bien_titre) ?>
                                    </strong>
                                    <small>
                                        <?= e($loyer->client_prenom . ' ' . $loyer->client_nom) ?>
                                    </small>
                                </td>
                                <td>
                                    <?= e(display_month($loyer->mois_concerne)) ?>
                                </td>
                                <td class="nowrap">
                                    <?= e(money($loyer->montant)) ?>
                                </td>
                                <td>
                                    <?= e(display_date($loyer->date_echeance)) ?>
                                </td>
                                <td>
                                    <?= e(display_date($loyer->date_paiement)) ?>
                                    <?php if ($loyer->mode_paiement): ?>
                                        <small>
                                            <?= e(status_label($loyer->mode_paiement)) ?>
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge <?= e(strtolower($loyer->statut)) ?>">
                                        <?= e(status_label($loyer->statut)) ?>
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
<?php if (in_array($section, ['incidents'], true)): ?>
    <section class="card table-section" id="incidents">
        <div class="section-heading">
            <div>
                <h2>
                    <?= e(traduire('issues.title')) ?>
                </h2>
                <p class="muted">
                    <?= e(traduire('issues.copy')) ?>
                </p>
            </div>
            <span class="result-count">
                <?= e(traduire('issues.open_count', ['count' => $open])) ?>
            </span>
        </div>
        <?php if (empty($incidents)): ?>
            <div class="empty-state compact">
                <p>
                    <?= e(traduire('issues.none')) ?>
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
                                <?= e(traduire('issues.property_tenant')) ?>
                            </th>
                            <th>
                                <?= e(traduire('client.priority')) ?>
                            </th>
                            <th>
                                <?= e(traduire('common.status')) ?>
                            </th>
                            <th>
                                <?= e(traduire('issues.resolution')) ?>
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
                                        <?= e(display_date($incident->created_at)) ?>
                                    </small>
                                </td>
                                <td>
                                    <?= e($incident->bien_titre) ?>
                                    <small>
                                        <?= e($incident->client_prenom . ' ' . $incident->client_nom) ?>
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
                                <td class="resolution-cell">
                                    <?php if ($incident->statut !== 'RESOLU'): ?>
                                        <form method="post"
                                            action="<?= e(base_url('/agent/incidents/' . $incident->id . '/resoudre')) ?>"
                                            class="form-stack tight">
                                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                            <label class="sr-only" for="resolution-<?= e($incident->id) ?>">
                                                <?= e(traduire('issues.resolution_comment')) ?>
                                            </label>
                                            <textarea id="resolution-<?= e($incident->id) ?>" name="commentaire_resolution"
                                                placeholder="<?= e(traduire('issues.resolution_placeholder')) ?>" rows="2" required></textarea>
                                            <button class="button button-small button-light" type="submit">
                                                <?= e(traduire('issues.mark_resolved')) ?>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <p class="preserve-lines">
                                            <?= e($incident->commentaire_resolution) ?>
                                        </p>
                                        <small>
                                            <?= e(display_date($incident->resolved_at)) ?>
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