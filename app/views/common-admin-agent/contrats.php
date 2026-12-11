<?php if ($section === 'contrats'): ?>
    <section class="card table-section" id="contrats">
        <div class="section-heading">
            <div>
                <h2><?= e(traduire($isAdmin ? 'contracts.all' : 'contracts.rental')) ?></h2>
                <p class="muted">
                    <?= e(traduire($isAdmin ? 'contracts.admin_copy' : 'contracts.agent_copy')) ?>
                </p>
            </div>
        </div>
        <?php if (empty($contrats)): ?>
            <div class="empty-state compact">
                <p><?= e(traduire($isAdmin ? 'contracts.none_admin' : 'contracts.none_agent')) ?></p>
            </div>
        <?php else: ?>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th><?= e(traduire('contracts.lease_property')) ?></th>
                            <th><?= e(traduire('contracts.tenant')) ?></th>
                            <th><?= e(traduire('contracts.start')) ?></th>
                            <th><?= e(traduire('contracts.rent_due')) ?></th>
                            <th><?= e(traduire('contracts.deposit')) ?></th>
                            <th><?= e(traduire('common.status')) ?></th>
                            <?php if ($isAdmin): ?><th><?= e(traduire('properties.responsible_agent')) ?></th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($contrats as $contrat): ?>
                            <tr>
                                <td>
                                    <strong><?= e($contrat->numero_bail) ?></strong>
                                    <small><?= e($contrat->bien_titre) ?></small>
                                </td>
                                <td><?= e($contrat->client_prenom . ' ' . $contrat->client_nom) ?></td>
                                <td><?= e(display_date($contrat->date_debut)) ?></td>
                                <td class="nowrap">
                                    <?= e(money($contrat->loyer_fixe)) ?>
                                    <small><?= e(traduire('contracts.due_day', ['day' => $contrat->jour_echeance])) ?></small>
                                </td>
                                <td class="nowrap"><?= e(money($contrat->caution_versee)) ?></td>
                                <td><span class="badge <?= e(strtolower($contrat->statut)) ?>"><?= e(status_label($contrat->statut)) ?></span></td>
                                <?php if ($isAdmin): ?><td><?= e($contrat->agent_prenom . ' ' . $contrat->agent_nom) ?></td><?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>
