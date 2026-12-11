<?php if ($section === 'visites'): ?>
    <?php $visiteBasePath = $isAdmin ? '/admin' : '/agent'; ?>
    <section class="card table-section" id="visites">
        <div class="section-heading">
            <div>
                <h2><?= e(traduire($isAdmin ? 'visits.all' : 'visits.requests')) ?></h2>
                <p class="muted">
                    <?= e(traduire($isAdmin ? 'visits.admin_copy' : 'visits.agent_copy')) ?>
                </p>
            </div>
            <?php if (!$isAdmin): ?>
                <span class="result-count"><?= e(traduire('visits.count', ['count' => count($visites)])) ?></span>
            <?php endif; ?>
        </div>
        <?php if (empty($visites)): ?>
            <div class="empty-state compact">
                <p><?= e(traduire($isAdmin ? 'visits.none_admin' : 'visits.none_agent')) ?></p>
            </div>
        <?php else: ?>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th><?= e(traduire('visits.property_client')) ?></th>
                            <th><?= e(traduire('visits.desired_slot')) ?></th>
                            <th><?= e(traduire('visits.message')) ?></th>
                            <th><?= e(traduire('common.status')) ?></th>
                            <th><?= e(traduire($isAdmin ? 'properties.responsible_agent' : 'visits.action')) ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($visites as $visite): ?>
                            <tr>
                                <td>
                                    <a href="<?= e(base_url($visiteBasePath . '/visites/' . $visite->id)) ?>">
                                        <strong><?= e($visite->bien_titre) ?></strong>
                                    </a>
                                    <small><?= e($visite->client_prenom . ' ' . $visite->client_nom) ?></small>
                                    <small><?= e($visite->client_email) ?></small>
                                </td>
                                <td class="nowrap"><?= e(display_date($visite->date_visite, true)) ?></td>
                                <td class="message-cell"><?= e($visite->message_client ?: traduire('common.none')) ?></td>
                                <td>
                                    <span
                                        class="badge <?= e(strtolower($visite->statut)) ?>"><?= e(status_label($visite->statut)) ?></span>
                                </td>
                                <td>
                                    <?php if ($isAdmin): ?>
                                        <?= e($visite->agent_prenom . ' ' . $visite->agent_nom) ?>
                                    <?php elseif ($visite->bien_statut === 'DISPONIBLE' && $visite->statut === 'EN_ATTENTE'): ?>
                                        <form method="post" action="<?= e(base_url('/agent/visites/' . $visite->id . '/confirmer')) ?>">
                                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                            <button class="button button-small" type="submit"><?= e(traduire('visits.confirm')) ?></button>
                                        </form>
                                        <form method="post" action="<?= e(base_url('/agent/visites/' . $visite->id . '/refuser')) ?>">
                                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                            <button class="button button-small" type="submit"><?= e(traduire('visits.delete')) ?></button>
                                        </form>
                                    <?php elseif ($visite->bien_statut === 'DISPONIBLE' && $visite->statut === 'CONFIRMEE'): ?>
                                        <a class="button button-small button-light"
                                            href="<?= e(base_url('/agent/visites/' . $visite->id . '/contrat')) ?>"><?= e(traduire('visits.create_lease')) ?></a>
                                    <?php else: ?>
                                        <span class="muted">—</span>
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