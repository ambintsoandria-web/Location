<?php
?>
<?php if ($section === 'loyers'): ?>
    <section class="card table-section" id="loyers">
        <div class="section-heading">
            <div>
                <h2><?= e(traduire($isAdmin ? 'rents.all' : 'rents.tracking')) ?></h2>
                <p class="muted">
                    <?= e(traduire($isAdmin ? 'rents.admin_copy' : 'rents.agent_copy')) ?>
                </p>
            </div>
            <span class="badge en_retard"><?= e(traduire('dashboard.amount_overdue', ['amount' => money($totalRetard)])) ?></span>
        </div>
        <?php if (empty($loyers)): ?>
            <div class="empty-state compact"><p><?= e(traduire('rents.none')) ?></p></div>
        <?php else: ?>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th><?= e(traduire('rents.property_tenant')) ?></th>
                            <th><?= e(traduire('rents.month')) ?></th>
                            <th><?= e(traduire('rents.amount')) ?></th>
                            <th><?= e(traduire('rents.due_date')) ?></th>
                            <th><?= e(traduire('rents.payment')) ?></th>
                            <th><?= e(traduire('common.status')) ?></th>
                            <?php if ($isAdmin): ?><th><?= e(traduire('properties.responsible_agent')) ?></th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($loyers as $loyer): ?>
                            <?php $monthNumber = substr($loyer->mois_concerne, 5, 2); ?>
                            <tr>
                                <td>
                                    <strong><?= e($loyer->bien_titre) ?></strong>
                                    <small><?= e($loyer->client_prenom . ' ' . $loyer->client_nom) ?></small>
                                </td>
                                <td><?= e(traduire('month.' . $monthNumber) . ' ' . substr($loyer->mois_concerne, 0, 4)) ?></td>
                                <td class="nowrap"><?= e(money($loyer->montant)) ?></td>
                                <td><?= e(display_date($loyer->date_echeance)) ?></td>
                                <td>
                                    <?= e(display_date($loyer->date_paiement)) ?>
                                    <?php if ($loyer->mode_paiement): ?>
                                        <small><?= e(status_label($loyer->mode_paiement)) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge <?= e(strtolower($loyer->statut)) ?>"><?= e(status_label($loyer->statut)) ?></span></td>
                                <?php if ($isAdmin): ?><td><?= e($loyer->agent_prenom . ' ' . $loyer->agent_nom) ?></td><?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>
